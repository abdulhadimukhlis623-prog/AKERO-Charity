<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Job;
use App\Mail\ApplicationStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = JobApplication::with('job');
        
        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $applications = $query->orderBy('created_at', 'desc')->paginate(20);
        $jobs = Job::orderBy('title')->get();
        
        return view('admin.applications.index', compact('applications', 'jobs'));
    }

    public function show(JobApplication $application)
    {
        $application->load('job', 'reviewer');
        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,accepted,rejected',
            'admin_notes' => 'nullable|string|max:1000'
        ]);
        
        $oldStatus = $application->status;
        $application->status = $request->status;
        
        if ($request->filled('admin_notes')) {
            $application->admin_notes = $request->admin_notes;
        }
        
        $application->reviewed_at = now();
        $application->reviewed_by = auth()->id();
        $application->save();
        
        // Send email notification
        try {
            Mail::to($application->email)->send(new ApplicationStatusUpdated($application));
        } catch (\Exception $e) {
            // Log error but don't stop the process
            \Log::error('Failed to send application status email: ' . $e->getMessage());
        }
        
        return redirect()->route('admin.applications.show', $application)
                        ->with('success', 'Application status updated successfully! Email has been sent to the applicant.');
    }

    public function downloadResume(JobApplication $application)
    {
        if (!$application->resume_path) {
            return back()->with('error', 'No resume file found for this application.');
        }
        
        $filePath = storage_path('app/public/' . $application->resume_path);
        
        if (!file_exists($filePath)) {
            return back()->with('error', 'Resume file not found.');
        }
        
        $fileName = 'Resume_' . $application->full_name . '_' . $application->job->title . '.pdf';
        
        return response()->download($filePath, $fileName);
    }
}