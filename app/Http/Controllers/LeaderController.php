<?php
// app/Http/Controllers/LeaderController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leader;
use App\Models\LeadershipGroup;
use Illuminate\Support\Facades\Validator;

class LeaderController extends Controller
{
    public function index(Request $request)
    {
        $leaders = Leader::with('group')->latest()->get();
        
        // For AJAX request (single page)
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'leaders' => $leaders
            ]);
        }
        
        $groups = LeadershipGroup::where('status', 1)->get();
        return view('admin.leaders.index', compact('leaders', 'groups'));
    }

    public function show($id)
    {
        $leader = Leader::with('group')->findOrFail($id);
        if (request()->ajax() || request()->expectsJson()) {
            return response()->json($leader);
        }
        return view('admin.leaders.show', compact('leader'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:255',
            'position' => 'required|string|min:3|max:255',
            'biography' => 'required|string|min:10',
            'email' => 'nullable|email|unique:leaders,email',
            'phone' => 'nullable|numeric|digits_between:8,20|unique:leaders,phone',
            'leadership_group_id' => 'required|exists:leadership_groups,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/leaders'), $imageName);
        }

        $leader = Leader::create([
            'leadership_group_id' => $request->leadership_group_id,
            'name' => $request->name,
            'position' => $request->position,
            'biography' => $request->biography,
            'image' => $imageName,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => $request->has('status') ? 1 : 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Leader created successfully',
            'leader' => $leader->load('group')
        ]);
    }

    public function update(Request $request, $id)
    {
        $leader = Leader::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:255|unique:leaders,name,' . $id,
            'position' => 'required|string|min:3|max:255',
            'biography' => 'required|string|min:10',
            'email' => 'nullable|email|unique:leaders,email,' . $id,
            'phone' => 'nullable|numeric|digits_between:8,20|unique:leaders,phone,' . $id,
            'leadership_group_id' => 'required|exists:leadership_groups,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $imageName = $leader->image;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($leader->image && file_exists(public_path('uploads/leaders/' . $leader->image))) {
                unlink(public_path('uploads/leaders/' . $leader->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/leaders'), $imageName);
        }

        $leader->update([
            'leadership_group_id' => $request->leadership_group_id,
            'name' => $request->name,
            'position' => $request->position,
            'biography' => $request->biography,
            'image' => $imageName,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => $request->has('status') ? 1 : 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Leader updated successfully',
            'leader' => $leader->load('group')
        ]);
    }

    public function destroy($id)
    {
        $leader = Leader::findOrFail($id);
        if ($leader->image && file_exists(public_path('uploads/leaders/' . $leader->image))) {
            unlink(public_path('uploads/leaders/' . $leader->image));
        }
        $leader->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Leader deleted successfully'
        ]);
    }

    public function changeStatus($id)
    {
        $leader = Leader::findOrFail($id);
        $leader->status = !$leader->status;
        $leader->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }
}
?>