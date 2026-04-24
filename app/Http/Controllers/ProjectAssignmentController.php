<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Beneficiary;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectAssignmentController extends Controller
{
    public function index(Project $project)
    {
        $beneficiaries = Beneficiary::where('status',1)->get();
        $staff = Staff::where('status',1)->get();

        $project->load('beneficiaries');

        return view('admin.projects.assign', compact(
            'project',
            'beneficiaries',
            'staff'
        ));
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'assignments' => 'required|array'
        ]);

        DB::transaction(function () use ($request, $project) {

            $project->beneficiaries()->detach();

            foreach ($request->assignments as $item) {

                $project->beneficiaries()->attach($item['beneficiary_id'], [
                    'staff_id' => $item['staff_id'],
                    'notes' => $item['notes'] ?? null
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Assignments saved successfully'
        ]);
    }
}
