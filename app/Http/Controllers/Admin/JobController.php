<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Province;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with(['province', 'district']);
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }
        
        // Employment type filter
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }
        
        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('status', 'published')->where('is_active', true)->where('application_deadline', '>=', Carbon::today());
            } elseif ($request->status === 'closed') {
                $query->where(function($q) {
                    $q->where('status', 'closed')
                      ->orWhere('status', '!=', 'published')
                      ->orWhere('application_deadline', '<', Carbon::today())
                      ->orWhere('is_active', false);
                });
            }
        }
        
        $jobs = $query->orderBy('created_at', 'desc')->paginate(15);
        $jobs->appends($request->query());
        
        // Stats
        $totalJobs = Job::count();
        $activeJobs = Job::where('status', 'published')->where('is_active', true)->where('application_deadline', '>=', Carbon::today())->count();
        $totalApplications = Job::sum('applications_count');
        $expiringSoon = Job::where('status', 'published')
                          ->where('is_active', true)
                          ->whereBetween('application_deadline', [Carbon::today(), Carbon::today()->addDays(7)])
                          ->count();
        
        return view('admin.jobs.index', compact('jobs', 'totalJobs', 'activeJobs', 'totalApplications', 'expiringSoon'));
    }

    public function create()
    {
        $provinces = Province::orderBy('name')->get();
        return view('admin.jobs.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateJob($request);
        
        // Format salary range
        $validated['salary_range'] = $this->formatSalaryRange(
            $validated['salary_min'] ?? null, 
            $validated['salary_max'] ?? null, 
            $validated['currency']
        );
        
        $validated['slug'] = Str::slug($request->title) . '-' . uniqid();
        $validated['is_active'] = $request->has('is_active');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['status'] = $request->input('status', 'draft');
        
        // Additional deadline validation for published status
        if ($validated['status'] === 'published') {
            $deadline = Carbon::parse($validated['application_deadline']);
            if ($deadline->isPast()) {
                return back()->withErrors(['application_deadline' => 'Deadline must be in the future for published jobs.'])->withInput();
            }
        }
        
        Job::create($validated);
        
        return redirect()->route('admin.jobs.index')
                        ->with('success', 'Job created successfully!');
    }

    public function show(Job $job)
    {
        $job->load(['province', 'district']);
        return view('admin.jobs.show', compact('job'));
    }

    public function edit(Job $job)
    {
        $provinces = Province::orderBy('name')->get();
        $districts = District::where('province_id', $job->province_id)->orderBy('name')->get();
        return view('admin.jobs.edit', compact('job', 'provinces', 'districts'));
    }

    public function update(Request $request, Job $job)
    {
        $validated = $this->validateJob($request, $job->id);
        
        // Format salary range
        $validated['salary_range'] = $this->formatSalaryRange(
            $validated['salary_min'] ?? null, 
            $validated['salary_max'] ?? null, 
            $validated['currency']
        );
        
        $validated['is_active'] = $request->has('is_active');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['status'] = $request->input('status', 'draft');
        
        // Validate status change conditions
        if ($validated['status'] === 'published' && $job->status !== 'published') {
            $deadline = Carbon::parse($validated['application_deadline']);
            if ($deadline->isPast()) {
                return back()->withErrors(['status' => 'Cannot publish a job with a past deadline. Please extend the deadline first.'])->withInput();
            }
        }
        
        $job->update($validated);
        
        return redirect()->route('admin.jobs.index')
                        ->with('success', 'Job updated successfully!');
    }

    public function destroy(Job $job)
    {
        // Delete related applications first
        $job->applications()->delete();
        $job->delete();
        
        return redirect()->route('admin.jobs.index')
                        ->with('success', 'Job deleted successfully!');
    }

    public function getDistricts($provinceId)
    {
        $districts = District::where('province_id', $provinceId)->orderBy('name')->get();
        return response()->json($districts);
    }

    public function toggleStatus(Job $job)
    {
        if ($job->status === 'published') {
            $job->status = 'closed';
            $job->is_active = false;
            $message = 'Job closed successfully!';
        } elseif ($job->status === 'closed') {
            if ($job->application_deadline && $job->application_deadline->isPast()) {
                return redirect()->route('admin.jobs.index')
                                ->with('error', 'Cannot reopen: Application deadline has passed. Please edit and extend the deadline first.');
            }
            $job->status = 'published';
            $job->is_active = true;
            $message = 'Job reopened successfully!';
        } elseif ($job->status === 'draft') {
            if ($job->application_deadline && $job->application_deadline->isPast()) {
                return redirect()->route('admin.jobs.index')
                                ->with('error', 'Cannot publish: Application deadline has passed. Please edit and extend the deadline first.');
            }
            $job->status = 'published';
            $job->is_active = true;
            $message = 'Job published successfully!';
        }
        
        $job->save();
        
        return redirect()->route('admin.jobs.index')
                        ->with('success', $message);
    }

    private function validateJob(Request $request, $jobId = null)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'responsibilities' => 'nullable|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'employment_type' => 'required|in:full_time,part_time,contract,internship,remote',
            'experience_level' => 'required|in:entry,junior,mid,senior,lead',
            'gender_preference' => 'required|in:male,female,both',
            'province_id' => 'nullable|exists:provinces,id',
            'district_id' => 'nullable|exists:districts,id',
            'address' => 'nullable|string|max:500',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gt:salary_min',
            'currency' => 'required|string|size:3|in:USD,EUR,GBP,CAD,AUD,JPY',
            'vacancies' => 'required|integer|min:1|max:999',
            'application_deadline' => 'required|date',
            'status' => 'in:draft,published,closed',
        ];
        
        $messages = [
            'salary_max.gt' => 'Maximum salary must be greater than minimum salary.',
            'description.min' => 'Description must be at least 50 characters.',
            'application_deadline.required' => 'Application deadline is required.',
            'vacancies.max' => 'Vacancies cannot exceed 999.',
        ];
        
        return $request->validate($rules, $messages);
    }

    private function formatSalaryRange($min, $max, $currency)
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'JPY' => '¥',
        ];
        
        $symbol = $symbols[$currency] ?? $currency;
        
        if ($min && $max && $min > 0 && $max > 0) {
            return $symbol . number_format($min) . ' - ' . $symbol . number_format($max);
        } elseif ($min && $min > 0) {
            return $symbol . number_format($min) . '+';
        } elseif ($max && $max > 0) {
            return 'Up to ' . $symbol . number_format($max);
        }
        
        return 'Negotiable';
    }
}