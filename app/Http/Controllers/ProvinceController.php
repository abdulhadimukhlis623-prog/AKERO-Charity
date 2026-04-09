<?php

namespace App\Http\Controllers;

use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index()
    {
        $provinces = Province::latest()->get();
        return view('admin.provinces.index', compact('provinces'));
    }

    public function store(Request $request)
    {
       $request->validate([
    'name' => 'required|min:3|unique:provinces,name,' . ($id ?? 'NULL') . ',id',
    'code' => 'nullable|regex:/^[A-Z]{2,5}$/'
]);

        $province = Province::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => 1 // default active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Province added successfully',
            'data' => $province
        ]);
    }

    public function edit($id)
    {
        return response()->json(Province::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $province = Province::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:provinces,name,' . $id,
            'code' => 'nullable'
        ]);

        $province->update([
            'name' => $request->name,
            'code' => $request->code
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Province updated successfully'
        ]);
    }

    public function destroy($id)
    {
        Province::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Province deleted successfully'
        ]);
    }

    public function changeStatus($id)
    {
        $province = Province::findOrFail($id);
        $province->status = !$province->status;
        $province->save();

        return response()->json([
            'success' => true,
            'message' => $province->status 
                ? 'Province activated successfully' 
                : 'Province inactivated successfully'
        ]);
    }
}