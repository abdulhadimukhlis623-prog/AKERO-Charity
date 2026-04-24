<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Category;
use App\Models\Donor;
use App\Models\Province;
use App\Models\Beneficiary;
use App\Models\Staff;
use App\Models\BeneficiaryProject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
public function index()
{
    $projects = Project::with(['category', 'donor', 'provinces'])
        ->select('projects.*')
        ->withCount([
            'beneficiaries as unique_beneficiaries' => function($query) {
                $query->select(\DB::raw('COUNT(DISTINCT beneficiary_id)'));
            }
        ])
        ->latest()
        ->get();

    return view('admin.projects.index', compact('projects'));
}

    public function create()
    {
        $categories = Category::where('status',1)->get();
        $donors = Donor::all();
        $provinces = Province::where('status',1)->get();
        
        // Get all beneficiaries and staff for the add modals
        $beneficiaries = Beneficiary::with(['province', 'district', 'registeredBy'])->active()->latest()->get();
        $staffMembers = Staff::active()->latest()->get();

        return view('admin.projects.create', compact('categories','donors','provinces', 'beneficiaries', 'staffMembers'));
    }
public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'donor_id' => 'required|exists:donors,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'full_description' => 'required|string',
            'details_text' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'beneficiaries_limit' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'provinces' => 'required|array|min:1',
            'beneficiary_assignments' => 'nullable|array',
            'beneficiary_assignments.*.beneficiary_id' => 'required|exists:beneficiaries,id',
            'beneficiary_assignments.*.assigned_staff_ids' => 'nullable|string',
            'beneficiary_assignments.*.assistance_type' => 'nullable|string|max:255',
            'beneficiary_assignments.*.notes' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request) {
            $project = Project::create([
                'category_id' => $request->category_id,
                'donor_id' => $request->donor_id,
                'title' => $request->title,
                'short_description' => $request->short_description,
                'full_description' => $request->full_description,
                'details_text' => $request->details_text,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'beneficiaries_limit' => $request->beneficiaries_limit,
            ]);

            if($request->hasFile('image')){
                $imagePath = $request->file('image')->store('projects', 'public');
                $project->image = $imagePath;
                $project->save();
            }

            $project->provinces()->attach($request->provinces);

            // Save beneficiary assignments with multiple staff
            if ($request->has('beneficiary_assignments')) {
                foreach ($request->beneficiary_assignments as $assignment) {
                    $staffIds = explode(',', $assignment['assigned_staff_ids']);
                    
                    foreach ($staffIds as $staffId) {
                        if (!empty($staffId)) {
                            BeneficiaryProject::create([
                                'project_id' => $project->id,
                                'beneficiary_id' => $assignment['beneficiary_id'],
                                'assigned_staff_id' => $staffId,
                                'assistance_type' => $assignment['assistance_type'] ?? null,
                                'notes' => $assignment['notes'] ?? null,
                                'assigned_date' => now(),
                            ]);
                        }
                    }
                }
            }
        });

        return response()->json(['success' => true, 'message' => 'Project created successfully']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'errors' => $e->errors()], 422);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
    }
}
    

 public function show(Project $project)
{
    $project->load([
        'category',
        'donor',
        'provinces',
        'beneficiaryAssignments' => function($q) {
            $q->with(['beneficiary' => function($b) {
                $b->with(['province', 'district', 'registeredBy']);
            }, 'assignedStaff']);
        }
    ]);
    
    return view('admin.projects.show', compact('project'));
}

    public function edit(Project $project)
    {
        $categories = Category::all();
        $donors = Donor::all();
        $provinces = Province::all();
        
        // Get all beneficiaries and staff for the add modals
        $beneficiaries = Beneficiary::with(['province', 'district', 'registeredBy'])->active()->latest()->get();
        $staffMembers = Staff::active()->latest()->get();
        
        // Load existing assignments
        $project->load(['beneficiaryAssignments' => function($q) {
            $q->with(['beneficiary', 'assignedStaff']);
        }]);

        return view('admin.projects.edit',
            compact('project','categories','donors','provinces', 'beneficiaries', 'staffMembers'));
    }

 public function update(Request $request, Project $project)
{
    try {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'donor_id' => 'required|exists:donors,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'full_description' => 'required|string',
            'details_text' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'beneficiaries_limit' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'provinces' => 'required|array|min:1',
            'beneficiary_assignments' => 'nullable|array',
            'beneficiary_assignments.*.beneficiary_id' => 'required|exists:beneficiaries,id',
            'beneficiary_assignments.*.assigned_staff_ids' => 'nullable|string',
            'beneficiary_assignments.*.assistance_type' => 'nullable|string|max:255',
            'beneficiary_assignments.*.notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $project) {
    // Update project basic info
    $project->update([
        'category_id' => $request->category_id,
        'donor_id' => $request->donor_id,
        'title' => $request->title,
        'short_description' => $request->short_description,
        'full_description' => $request->full_description,
        'details_text' => $request->details_text,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'beneficiaries_limit' => $request->beneficiaries_limit,
    ]);

    // Update image
    if ($request->hasFile('image')) {
        if ($project->image && Storage::disk('public')->exists($project->image)) {
            Storage::disk('public')->delete($project->image);
        }
        $project->image = $request->file('image')->store('projects', 'public');
        $project->save();
    }

    // Update provinces
    $project->provinces()->sync($request->provinces);

    // ========== SIMPLE FIX: Delete all and recreate ==========
    // Delete all existing beneficiary assignments for this project
    BeneficiaryProject::where('project_id', $project->id)->delete();
    
    // Create new assignments
    if ($request->has('beneficiary_assignments')) {
        foreach ($request->beneficiary_assignments as $assignment) {
            // Skip if beneficiary_id is missing
            if (empty($assignment['beneficiary_id'])) {
                continue;
            }
            
            // Handle staff IDs - could be array or comma-separated string
            $staffIds = [];
            if (isset($assignment['assigned_staff_ids'])) {
                if (is_array($assignment['assigned_staff_ids'])) {
                    $staffIds = $assignment['assigned_staff_ids'];
                } else {
                    $staffIds = explode(',', $assignment['assigned_staff_ids']);
                }
            }
            
            // Clean staff IDs
            $staffIds = array_filter(array_map('trim', $staffIds));
            
            // If no staff selected, skip this beneficiary
            if (empty($staffIds)) {
                continue;
            }
            
            // Create assignment for each staff member
            foreach ($staffIds as $staffId) {
                BeneficiaryProject::create([
                    'project_id' => $project->id,
                    'beneficiary_id' => $assignment['beneficiary_id'],
                    'assigned_staff_id' => $staffId,
                    'assistance_type' => $assignment['assistance_type'] ?? null,
                    'notes' => $assignment['notes'] ?? null,
                    'assigned_date' => now(),
                ]);
            }
        }
    }
});

        return response()->json(['success' => true, 'message' => 'Project updated successfully'], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'errors' => $e->errors()], 422);
    } catch (\Exception $e) {
        \Log::error('Project update failed: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
    }
}

    public function destroy(Project $project)
    {
        try {
            if ($project->image && Storage::disk('public')->exists($project->image)) {
                Storage::disk('public')->delete($project->image);
            }
            
            $project->beneficiaryAssignments()->delete();
            $project->provinces()->detach();
            $project->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Project deletion failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // API endpoints for AJAX searching
    public function searchBeneficiaries(Request $request)
    {
        $search = $request->get('q', '');
        $beneficiaries = Beneficiary::with(['province', 'district', 'registeredBy'])
            ->active()
            ->where('full_name', 'like', "%{$search}%")
            ->orWhere('father_name', 'like', "%{$search}%")
            ->orWhere('tazkira_number', 'like', "%{$search}%")
            ->limit(20)
            ->get();
            
        return response()->json($beneficiaries);
    }
    
    public function searchStaff(Request $request)
    {
        $search = $request->get('q', '');
        $staff = Staff::active()
            ->where('first_name', 'like', "%{$search}%")
            ->orWhere('last_name', 'like', "%{$search}%")
            ->orWhere('position', 'like', "%{$search}%")
            ->limit(20)
            ->get();
            
        return response()->json($staff);
    }
}