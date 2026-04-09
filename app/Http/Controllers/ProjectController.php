<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Category;
use App\Models\Donor;
use App\Models\Province;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['category','donor','provinces'])
            ->latest()
            ->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = Category::where('status',1)->get();
        $donors = Donor::all();
        $provinces = Province::where('status',1)->get();

        return view('admin.projects.create', compact('categories','donors','provinces'));
    }

    public function store(Request $request)
{
    try {

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'donor_id' => 'required|exists:donors,id',
            'title' => 'required|string|max:255',
            'full_description' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'beneficiaries' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'provinces' => 'required|array'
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
                'beneficiaries' => $request->beneficiaries,
            ]);

            if($request->hasFile('image')){
                $project->image = $request->file('image')->store('projects','public');
                $project->save();
            }

            $project->provinces()->attach($request->provinces);
        });

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully'
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Server error'
        ]);
    }
}

    public function show(Project $project)
    {
        $project->load(['category','donor','provinces']);
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $categories = Category::all();
        $donors = Donor::all();
        $provinces = Province::all();

        return view('admin.projects.edit',
            compact('project','categories','donors','provinces'));
    }


    public function update(Request $request, Project $project)
{
    try {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'beneficiaries' => 'required|integer|min:1',
            'provinces' => 'required|array'
        ]);

        DB::transaction(function () use ($request, $project) {

            $project->update($request->except('provinces','image'));

            if ($request->hasFile('image')) {

                if ($project->image && Storage::disk('public')->exists($project->image)) {
                    Storage::disk('public')->delete($project->image);
                }

                $project->image = $request->file('image')->store('projects','public');
                $project->save();
            }

            $project->provinces()->sync($request->provinces);
        });

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully'
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Server error'
        ], 500);
    }
}

 

    

    public function destroy(Project $project)
{
    try {

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Delete failed'
        ], 500);
    }
}
}