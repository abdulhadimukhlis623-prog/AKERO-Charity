<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Province;
use App\Models\District;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with(['province', 'district'])->latest()->get();
        $provinces = Province::active()->get();
        
        return view('admin.staff.index', compact('staff', 'provinces'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:staff,email',
            'hire_date' => 'nullable|date',
            'status' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $data['status'] = $request->status ?? 1;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('staff', 'public');
        }

        $staff = Staff::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Staff created successfully',
            'staff' => $staff->load(['province', 'district'])
        ]);
    }

    public function show(Staff $staff)
    {
        $staff->load(['province', 'district']);
        return response()->json([
            'success' => true,
            'staff' => $staff
        ]);
    }

    public function edit(Staff $staff)
    {
        $staff->load(['province', 'district']);
        return response()->json([
            'success' => true,
            'staff' => $staff
        ]);
    }

    public function update(Request $request, Staff $staff)
    {
        $validator = Validator::make($request->all(), [
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:staff,email,' . $staff->id,
            'hire_date' => 'nullable|date',
            'status' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        if ($request->hasFile('photo')) {
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }
            $data['photo'] = $request->file('photo')->store('staff', 'public');
        }

        $staff->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Staff updated successfully',
            'staff' => $staff->load(['province', 'district'])
        ]);
    }

    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return response()->json([
            'success' => true,
            'message' => 'Staff deleted successfully'
        ]);
    }

    public function getDistricts($provinceId)
    {
        $districts = District::where('province_id', $provinceId)->active()->get();
        return response()->json($districts);
    }
}