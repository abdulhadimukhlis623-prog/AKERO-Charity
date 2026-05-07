<?php
// app/Http/Controllers/ProjectController.php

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
            ->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $donors = Donor::all();
        $provinces = Province::where('status', 1)->get();
        
        $beneficiaries = Beneficiary::with(['province', 'district', 'registeredBy'])->active()->latest()->get();
        $staffMembers = Staff::active()->latest()->get();

        return view('admin.projects.create', compact('categories', 'donors', 'provinces', 'beneficiaries', 'staffMembers'));
    }

    public function store(Request $request)
{
    try {
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'donor_id' => 'required|exists:donors,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'full_description' => 'required|string',
            'details_text' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'beneficiary_selection_type' => 'required|in:list,number',
            'expected_beneficiary_count' => 'nullable|integer|min:1|required_if:beneficiary_selection_type,number',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'provinces' => 'required|array|min:1',
        ];
        
        // Only validate beneficiaries_limit for list selection type
        if ($request->beneficiary_selection_type == 'list') {
            $rules['beneficiaries_limit'] = 'required|integer|min:1';
            $rules['beneficiary_assignments'] = 'nullable|array';
            $rules['beneficiary_assignments.*.beneficiary_id'] = 'nullable|exists:beneficiaries,id';
            $rules['beneficiary_assignments.*.assigned_staff_ids'] = 'nullable|string';
            $rules['beneficiary_assignments.*.assistance_type'] = 'nullable|string|max:255';
            $rules['beneficiary_assignments.*.notes'] = 'nullable|string';
        }
        
        $validated = $request->validate($rules);

        DB::transaction(function() use ($request) {
            $projectData = [
                'category_id' => $request->category_id,
                'donor_id' => $request->donor_id,
                'title' => $request->title,
                'short_description' => $request->short_description,
                'full_description' => $request->full_description,
                'details_text' => $request->details_text,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'beneficiary_selection_type' => $request->beneficiary_selection_type,
                'expected_beneficiary_count' => $request->beneficiary_selection_type == 'number' ? (int)$request->expected_beneficiary_count : null,
            ];
            
            // Only add beneficiaries_limit for list selection type
            if ($request->beneficiary_selection_type == 'list') {
                $projectData['beneficiaries_limit'] = (int)$request->beneficiaries_limit;
            } else {
                $projectData['beneficiaries_limit'] = null;
            }
            
            $project = Project::create($projectData);

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('projects', 'public');
                $project->image = $imagePath;
                $project->save();
            }

            $project->provinces()->attach($request->provinces);

            // ==========================================================
            // BENEFICIARY AND STAFF ASSIGNMENTS
            // ==========================================================
            
            if ($request->beneficiary_selection_type == 'list') {
                // For 'list' selection - beneficiaries and staff
                if ($request->has('beneficiary_assignments')) {
                    foreach ($request->beneficiary_assignments as $assignment) {
                        if (empty($assignment['beneficiary_id'])) {
                            continue;
                        }
                        
                        $staffIds = [];
                        if (isset($assignment['assigned_staff_ids'])) {
                            if (is_array($assignment['assigned_staff_ids'])) {
                                $staffIds = $assignment['assigned_staff_ids'];
                            } else {
                                $staffIds = explode(',', $assignment['assigned_staff_ids']);
                            }
                        }
                        
                        $staffIds = array_filter(array_map('trim', $staffIds));
                        
                        if (empty($staffIds)) {
                            continue;
                        }
                        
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
            } else {
                // ==========================================================
                // For 'number' selection - only staff (no beneficiaries)
                // ==========================================================
                
                $staffIds = [];
                
                // Check for selected_staff_ids from the form
                if ($request->has('selected_staff_ids')) {
                    if (is_array($request->selected_staff_ids)) {
                        $staffIds = $request->selected_staff_ids;
                    } else {
                        $staffIds = explode(',', $request->selected_staff_ids);
                    }
                }
                
                $staffIds = array_filter(array_map('trim', $staffIds));
                $staffIds = array_unique($staffIds);
                
                // CRITICAL FIX: Store the exact expected_beneficiary_count
                $exactCount = (int)$request->expected_beneficiary_count;
                
                // For 'number' selection, create one record per staff member with beneficiary_id = null
                foreach ($staffIds as $staffId) {
                    BeneficiaryProject::create([
                        'project_id' => $project->id,
                        'beneficiary_id' => null,
                        'assigned_staff_id' => $staffId,
                        'assistance_type' => null,
                        'notes' => 'Assigned to all ' . $exactCount . ' expected beneficiaries',
                        'assigned_date' => now(),
                    ]);
                }
                
                \Log::info('Number selection staff saved', [
                    'project_id' => $project->id,
                    'staff_ids' => $staffIds,
                    'expected_count' => $exactCount
                ]);
            }
        });

        return response()->json(['success' => true, 'message' => 'Project created successfully']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'errors' => $e->errors()], 422);
    } catch (\Exception $e) {
        \Log::error('Project creation failed: ' . $e->getMessage());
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
    
    $beneficiaries = Beneficiary::with(['province', 'district', 'registeredBy'])->active()->latest()->get();
    $staffMembers = Staff::active()->latest()->get();
    
    $project->load(['beneficiaryAssignments' => function($q) {
        $q->with(['beneficiary', 'assignedStaff']);
    }]);

    return view('admin.projects.edit', compact('project', 'categories', 'donors', 'provinces', 'beneficiaries', 'staffMembers'));
}

public function update(Request $request, Project $project)
{
    try {
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'donor_id' => 'required|exists:donors,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'full_description' => 'required|string',
            'details_text' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'beneficiary_selection_type' => 'required|in:list,number',
            'expected_beneficiary_count' => 'nullable|integer|min:1|required_if:beneficiary_selection_type,number',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'provinces' => 'required|array|min:1',
        ];
        
        if ($request->beneficiary_selection_type == 'list') {
            $rules['beneficiaries_limit'] = 'required|integer|min:1';
            $rules['beneficiary_assignments'] = 'nullable|array';
            $rules['beneficiary_assignments.*.beneficiary_id'] = 'nullable|exists:beneficiaries,id';
            $rules['beneficiary_assignments.*.assigned_staff_ids'] = 'nullable|string';
            $rules['beneficiary_assignments.*.assistance_type'] = 'nullable|string|max:255';
            $rules['beneficiary_assignments.*.notes'] = 'nullable|string';
        }
        
        $validated = $request->validate($rules);

        DB::transaction(function () use ($request, $project) {
            $updateData = [
                'category_id' => $request->category_id,
                'donor_id' => $request->donor_id,
                'title' => $request->title,
                'short_description' => $request->short_description,
                'full_description' => $request->full_description,
                'details_text' => $request->details_text,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'beneficiary_selection_type' => $request->beneficiary_selection_type,
                'expected_beneficiary_count' => $request->beneficiary_selection_type == 'number' ? $request->expected_beneficiary_count : null,
            ];
            
            if ($request->beneficiary_selection_type == 'list') {
                $updateData['beneficiaries_limit'] = $request->beneficiaries_limit;
            } else {
                $updateData['beneficiaries_limit'] = null;
            }
            
            $project->update($updateData);

            if ($request->hasFile('image')) {
                if ($project->image && Storage::disk('public')->exists($project->image)) {
                    Storage::disk('public')->delete($project->image);
                }
                $project->image = $request->file('image')->store('projects', 'public');
                $project->save();
            }

            $project->provinces()->sync($request->provinces);

            // Delete all existing assignments
            BeneficiaryProject::where('project_id', $project->id)->delete();
            
            if ($request->beneficiary_selection_type == 'list') {
                // Create new assignments for 'list' selection type
                if ($request->has('beneficiary_assignments')) {
                    foreach ($request->beneficiary_assignments as $assignment) {
                        if (empty($assignment['beneficiary_id'])) {
                            continue;
                        }
                        
                        $staffIds = [];
                        if (isset($assignment['assigned_staff_ids'])) {
                            if (is_array($assignment['assigned_staff_ids'])) {
                                $staffIds = $assignment['assigned_staff_ids'];
                            } else {
                                $staffIds = explode(',', $assignment['assigned_staff_ids']);
                            }
                        }
                        
                        $staffIds = array_filter(array_map('trim', $staffIds));
                        
                        if (empty($staffIds)) {
                            continue;
                        }
                        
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
            } else {
                // For 'number' selection - only staff
                $staffIds = [];
                
                // Check for selected_staff_ids from the form
                if ($request->has('selected_staff_ids')) {
                    if (is_array($request->selected_staff_ids)) {
                        $staffIds = $request->selected_staff_ids;
                    } else {
                        $staffIds = explode(',', $request->selected_staff_ids);
                    }
                }
                
                $staffIds = array_filter(array_map('trim', $staffIds));
                $staffIds = array_unique($staffIds);
                
                // Create assignments for each selected staff member
                foreach ($staffIds as $staffId) {
                    BeneficiaryProject::create([
                        'project_id' => $project->id,
                        'beneficiary_id' => null,
                        'assigned_staff_id' => $staffId,
                        'assistance_type' => null,
                        'notes' => 'Assigned to all ' . ($request->expected_beneficiary_count ?? 0) . ' expected beneficiaries',
                        'assigned_date' => now(),
                    ]);
                }
                
                \Log::info('Number selection staff updated', [
                    'project_id' => $project->id,
                    'staff_ids' => $staffIds,
                    'expected_count' => $request->expected_beneficiary_count
                ]);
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
}