<?php
// app/Http/Controllers/Frontend/JobController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use App\Mail\NewJobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::active()->with('province', 'district');
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // Filter by employment type
        if ($request->has('employment_type') && $request->employment_type) {
            $query->where('employment_type', $request->employment_type);
        }
        
        // Filter by experience level
        if ($request->has('experience_level') && $request->experience_level) {
            $query->where('experience_level', $request->experience_level);
        }
        
        $jobs = $query->orderBy('is_featured', 'desc')
                      ->orderBy('created_at', 'desc')
                      ->paginate(12);
        
        $featuredJobs = Job::active()->where('is_featured', true)->limit(4)->get();
        
        return view('frontend.jobs.index', compact('jobs', 'featuredJobs'));
    }

    public function show($slug)
    {
        $job = Job::where('slug', $slug)
                  ->where('is_active', true)
                  ->with('province', 'district')
                  ->firstOrFail();
        
        // Increment views count
        $job->increment('views_count');
        
        $relatedJobs = Job::active()
                          ->where('id', '!=', $job->id)
                          ->where('employment_type', $job->employment_type)
                          ->limit(3)
                          ->get();
        
        return view('frontend.jobs.show', compact('job', 'relatedJobs'));
    }

    public function apply($slug)
    {
        $job = Job::where('slug', $slug)
                  ->where('is_active', true)
                  ->firstOrFail();
        
        return view('frontend.jobs.apply', compact('job'));
    }

    public function storeApplication(Request $request, $slug)
    {
        $job = Job::where('slug', $slug)->firstOrFail();
        
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'experience_years' => 'required|integer|min:0|max:50',
            'current_company' => 'nullable|string|max:255',
            'current_position' => 'nullable|string|max:255',
            'cover_letter' => 'required|string|min:100',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'portfolio_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
        ]);
        
        // Check if already applied
        $existingApplication = JobApplication::where('job_id', $job->id)
                                             ->where('email', $validated['email'])
                                             ->first();
        
        if ($existingApplication) {
            return back()->with('error', 'You have already applied for this position!');
        }
        
        // Upload resume
        $resumePath = $request->file('resume')->store('resumes', 'public');
        
        // Create application
        $application = JobApplication::create([
            'job_id' => $job->id,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'current_location' => $validated['current_location'],
            'experience_years' => $validated['experience_years'],
            'current_company' => $validated['current_company'],
            'current_position' => $validated['current_position'],
            'cover_letter' => $validated['cover_letter'],
            'resume_path' => $resumePath,
            'portfolio_url' => $validated['portfolio_url'],
            'linkedin_url' => $validated['linkedin_url'],
            'status' => 'pending'
        ]);
        
        // Increment applications count
        $job->increment('applications_count');
        
        // Send notification email to admin (optional)
        // Mail::to('admin@example.com')->send(new NewJobApplication($application));
        
        return redirect()->route('jobs.show', $job->slug)
                        ->with('success', 'Your application has been submitted successfully! We will contact you soon.');
    }
}