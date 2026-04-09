<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeadershipGroup;

class LeadershipGroupController extends Controller
{
    // ✅ INDEX PAGE
    public function index()
    {
        $groups = LeadershipGroup::latest()->get();
        return view('admin.leadership_groups.index', compact('groups'));
    }

    // ❌ NOT USED (AJAX SYSTEM)
    public function create()
    {
        return redirect()->route('leadership-groups.index');
    }

    // ✅ STORE (AJAX)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|min:3|unique:leadership_groups,name'
            ]);

            $group = LeadershipGroup::create([
                'name' => $request->name,
                'status' => 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Group Created Successfully',
                'data' => $group
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong'
            ]);
        }
    }

    // ✅ EDIT (RETURN DATA FOR MODAL)
    public function edit($id)
    {
        $group = LeadershipGroup::findOrFail($id);

        return response()->json($group);
    }

    // ✅ UPDATE (AJAX)
    public function update(Request $request, $id)
    {
        try {
            $group = LeadershipGroup::findOrFail($id);

            $request->validate([
                'name' => "required|min:3|unique:leadership_groups,name,$id"
            ]);

            $group->update([
                'name' => $request->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Group Updated Successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong'
            ]);
        }
    }

    // ✅ DELETE (AJAX)
    public function destroy($id)
    {
        try {
            LeadershipGroup::destroy($id);

            return response()->json([
                'success' => true,
                'message' => 'Deleted Successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Delete failed'
            ]);
        }
    }

    // ✅ STATUS TOGGLE (SWITCH BUTTON)
    public function changeStatus($id)
    {
        try {
            $group = LeadershipGroup::findOrFail($id);

            $group->status = !$group->status;
            $group->save();

            return response()->json([
                'success' => true,
                'message' => $group->status ? 'Group Activated' : 'Group Deactivated'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status change failed'
            ]);
        }
    }
}