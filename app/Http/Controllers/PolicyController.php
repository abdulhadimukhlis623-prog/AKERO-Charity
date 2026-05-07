<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Policy;
use Illuminate\Support\Facades\Validator;

class PolicyController extends Controller
{
    public function index()
    {
        $policies = Policy::latest()->paginate(10);
        return view('admin.policies.index', compact('policies'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255|unique:policies,title',
            'type' => 'required|max:255',
            'status' => 'required|in:Public,Protected',
            'description' => 'required|min:3',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:4096'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->all()
            ], 422);
        }

        $data = $request->only(['title','type','status','description']);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $fileName = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/policies'), $fileName);
            $data['document'] = 'uploads/policies/'.$fileName;
        }

        Policy::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Policy created successfully'
        ]);
    }

    public function edit(Policy $policy)
    {
        return response()->json($policy);
    }

    public function update(Request $request, Policy $policy)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255|unique:policies,title,' . $policy->id,
            'type' => 'required|max:255',
            'status' => 'required|in:Public,Protected',
            'description' => 'required',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:4096'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->all()
            ], 422);
        }

        $data = $request->only(['title','type','status','description']);

        if ($request->hasFile('document')) {

            if ($policy->document && file_exists(public_path($policy->document))) {
                unlink(public_path($policy->document));
            }

            $file = $request->file('document');
            $fileName = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/policies'), $fileName);
            $data['document'] = 'uploads/policies/'.$fileName;
        }

        $policy->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Policy updated successfully'
        ]);
    }

    public function destroy(Policy $policy)
    {
        if ($policy->document && file_exists(public_path($policy->document))) {
            unlink(public_path($policy->document));
        }

        $policy->delete();

        return response()->json([
            'status' => true,
            'message' => 'Policy deleted successfully'
        ]);
    }
   public function show($id)
{
    $policy = Policy::findOrFail($id);
    
    // Check if request is AJAX
    if (request()->ajax()) {
        return response()->json([
            'success' => true,
            'id' => $policy->id,
            'title' => $policy->title,
            'type' => $policy->type,
            'status' => $policy->status,
            'description' => $policy->description,
            'document' => $policy->document
        ]);
    }
    
    // For normal request (if you still want the view)
    return view('admin.policies.show', compact('policy'));
}
}