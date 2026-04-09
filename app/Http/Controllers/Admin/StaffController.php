<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Province;
use App\Models\District;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with(['province','district'])
            ->latest()
            ->get();

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $provinces = Province::active()->get();
        return view('admin.staff.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'province_id' => 'required',
            'district_id' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'position' => 'required',
            'salary' => 'nullable|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('staff', 'public');
        }

        Staff::create($data);

        return redirect()->route('admin.staff.index')
            ->with('success','Staff created successfully');
    }

    public function show(Staff $staff)
    {
        $staff->load(['province','district','village']);

        return view('admin.staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $provinces = Province::active()->get();
        $districts = District::where('province_id', $staff->province_id)
            ->active()
            ->get();

        return view('admin.staff.edit', compact('staff','provinces','districts'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'province_id' => 'required',
            'district_id' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'position' => 'required',
            'salary' => 'nullable|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {

            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }

            $data['photo'] = $request->file('photo')
                ->store('staff', 'public');
        }

        $staff->update($data);

        return redirect()->route('admin.staff.index')
            ->with('success','Staff updated successfully');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success','Staff deleted successfully');
    }

    // Province → District
    public function getDistricts($provinceId)
    {
        $districts = District::where('province_id', $provinceId)
            ->active()
            ->get();

        return response()->json($districts);
    }
}
