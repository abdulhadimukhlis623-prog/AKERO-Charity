<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Province;
use App\Models\District;
use App\Models\Village;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BeneficiaryController extends Controller
{
    public function index()
    {
        $beneficiaries = Beneficiary::with(['province', 'district', 'village', 'registeredBy'])
            ->latest()
            ->get();
        $provinces = Province::where('status', 1)->get();
        $staff = Staff::where('status', 1)->get();
        
        return view('admin.beneficiaries.index', compact('beneficiaries', 'provinces', 'staff'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'tazkira_number' => 'required|string|unique:beneficiaries,tazkira_number|max:50',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'phone_number' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'registered_by' => 'required|exists:staff,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();
            $data['status'] = 1;

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('beneficiaries', 'public');
            }

            $beneficiary = Beneficiary::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Beneficiary created successfully',
                'beneficiary' => $beneficiary->load(['province', 'district', 'village', 'registeredBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Beneficiary $beneficiary)
    {
        $beneficiary->load(['province', 'district', 'village', 'registeredBy', 'projects' => function($q) {
            $q->withPivot('assigned_staff_id', 'assistance_type', 'notes', 'assigned_date')
              ->with('category', 'donor');
        }]);
        
        return response()->json([
            'success' => true,
            'beneficiary' => $beneficiary
        ]);
    }

    public function edit(Beneficiary $beneficiary)
    {
        $beneficiary->load(['province', 'district', 'village']);
        return response()->json([
            'success' => true,
            'beneficiary' => $beneficiary
        ]);
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'tazkira_number' => ['required', 'string', 'max:50', Rule::unique('beneficiaries')->ignore($beneficiary->id)],
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'phone_number' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'registered_by' => 'required|exists:staff,id',
            'status' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();

            if ($request->hasFile('photo')) {
                if ($beneficiary->photo && Storage::disk('public')->exists($beneficiary->photo)) {
                    Storage::disk('public')->delete($beneficiary->photo);
                }
                $data['photo'] = $request->file('photo')->store('beneficiaries', 'public');
            }

            $beneficiary->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Beneficiary updated successfully',
                'beneficiary' => $beneficiary->load(['province', 'district', 'village', 'registeredBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Beneficiary $beneficiary)
    {
        try {
            if ($beneficiary->photo && Storage::disk('public')->exists($beneficiary->photo)) {
                Storage::disk('public')->delete($beneficiary->photo);
            }
            $beneficiary->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Beneficiary deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // AJAX Functions
    public function getDistricts($provinceId)
    {
        $districts = District::where('province_id', $provinceId)
            ->where('status', 1)
            ->get();
        return response()->json($districts);
    }

    public function getVillages($districtId)
    {
        $villages = Village::where('district_id', $districtId)
            ->where('status', 1)
            ->get();
        return response()->json($villages);
    }
}