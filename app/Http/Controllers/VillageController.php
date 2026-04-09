<?php

namespace App\Http\Controllers;

use App\Models\Village;
use App\Models\District;
use App\Models\Province;
use Illuminate\Http\Request;

class VillageController extends Controller
{
    public function index()
    {
        $villages = Village::with('district.province')->latest()->paginate(10);
        return view('admin.villages.index', compact('villages'));
    }

   public function create()
{
    $provinces = Province::active()
        ->orderBy('name')
        ->get();

    return view('admin.villages.create', compact('provinces'));
}


    public function store(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required'
        ]);

        $imagePath = null;
        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('villages','public');
        }

        Village::create([
            'district_id' => $request->district_id,
            'name' => $request->name,
            'image' => $imagePath,
            'status' => $request->status
        ]);

        return redirect()->route('villages.index') ->with([
            'message' => 'Province Created successfully!',
            'alert-type' => 'success'
        ]);
    }

    public function edit(Village $village)
    {
        $provinces = Province::where('status',1)->get();
        return view('admin.villages.edit', compact('village','provinces'));
    }

    public function update(Request $request, Village $village)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required'
        ]);

        if($request->hasFile('image')){
            if($village->image && file_exists(storage_path('app/public/'.$village->image))){
                unlink(storage_path('app/public/'.$village->image));
            }
            $imagePath = $request->file('image')->store('villages','public');
            $village->image = $imagePath;
        }

        $village->update([
            'district_id' => $request->district_id,
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()->route('villages.index') ->with([
            'message' => 'Province Updated successfully!',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Village $village)
    {
        if($village->image && file_exists(storage_path('app/public/'.$village->image))){
            unlink(storage_path('app/public/'.$village->image));
        }

        $village->delete();

        return redirect()->route('villages.index') ->with([
            'message' => 'Province Deleted successfully!',
            'alert-type' => 'success'
        ]);
    }

    // Show button
    public function show(Village $village)
    {
        return view('admin.villages.show', compact('village'));
    }

 public function getDistricts(Province $province)
{
    $districts = $province->districts()
        ->active()
        ->orderBy('name')
        ->get();

    return response()->json($districts);
}


}
