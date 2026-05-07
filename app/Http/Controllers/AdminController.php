<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Staff;
use App\Models\Donor;
use App\Models\Project;
use App\Models\Leader;
use App\Models\LeadershipGroup;
use App\Models\ContactMessage;
use App\Models\ProcurementItem;
use App\Models\Job;
use App\Models\JobApplication;
use Carbon\Carbon;
use Illuminate\Http\Request;
class AdminController extends Controller
{
    public function index()
    {
        // Categories Data
        $categories = Category::orderBy('id', 'desc')->get();
        
        // Staff Data
        $staff = Staff::with(['province', 'district'])->latest()->get();
        
        // Donors Data
        $donors = Donor::with(['category'])->latest()->get();
        
        // Projects Data
        $projects = Project::with(['category', 'donor', 'provinces'])
            ->select('projects.*')
            ->withCount([
                'beneficiaries as unique_beneficiaries' => function($query) {
                    $query->select(\DB::raw('COUNT(DISTINCT beneficiary_id)'));
                }
            ])
            ->latest()
            ->paginate(10);
        
        // Leaders Data
        $leaders = Leader::with('group')->latest()->get();
        $totalLeaders = $leaders->count();
        $activeLeadersCount = $leaders->where('status', 1)->count();
        $inactiveLeadersCount = $leaders->where('status', 0)->count();
        $leadershipGroups = LeadershipGroup::where('status', 1)->get();
        $departments = $leadershipGroups; // For departments count
        
        // Contact Messages Data
        $messages = ContactMessage::withCount('replies')
            ->latest()
            ->paginate(15);
        $unreadMessages = ContactMessage::where('status', 'unread')->count();
        $totalMessages = ContactMessage::count();
        $repliedMessages = ContactMessage::where('status', 'replied')->count();
        
        // Procurement Data
        $procurementItems = ProcurementItem::withCount('proposals')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Jobs Data
        $totalJobs = Job::count();
        $activeJobs = Job::where('status', 'published')
            ->where('is_active', true)
            ->where('application_deadline', '>=', Carbon::today())
            ->count();
        $totalApplications = Job::sum('applications_count');
        $expiringSoon = Job::where('status', 'published')
            ->where('is_active', true)
            ->whereBetween('application_deadline', [Carbon::today(), Carbon::today()->addDays(7)])
            ->count();
        
        // Job Applications Data
        $applications = JobApplication::with('job')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        // Pass all data to the view
        return view('admin.index', compact(
            'categories',
            'staff',
            'donors',
            'projects',
            'leaders',
            'totalLeaders',
            'activeLeadersCount',
            'inactiveLeadersCount',
            'leadershipGroups',
            'departments',
            'messages',
            'unreadMessages',
            'totalMessages',
            'repliedMessages',
            'procurementItems',
            'totalJobs',
            'activeJobs',
            'totalApplications',
            'expiringSoon',
            'applications'
        ));
    }
}
