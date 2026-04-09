<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Province;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
   public function index()
{
    $districts = District::with('province')->latest()->get();
    $provinces = Province::where('status',1)->get();

    return view('admin.districts.index', compact('districts','provinces'));
}

public function store(Request $request)
{
    $request->validate([
        'province_id' => 'required|exists:provinces,id',
        'name' => 'required|min:3|unique:districts,name,NULL,id,province_id,'.$request->province_id,
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $image = null;
    if($request->hasFile('image')){
        $image = $request->file('image')->store('districts','public');
    }

    District::create([
        'province_id'=>$request->province_id,
        'name'=>$request->name,
        'image'=>$image,
        'status'=>1
    ]);

    return response()->json(['success'=>true,'message'=>'District added successfully']);
}

public function edit($id)
{
    return response()->json(District::findOrFail($id));
}

public function update(Request $request,$id)
{
    $district = District::findOrFail($id);

    $request->validate([
        'province_id' => 'required|exists:provinces,id',
        'name' => 'required|min:3|unique:districts,name,'.$id.',id,province_id,'.$request->province_id,
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if($request->hasFile('image')){
        if($district->image){
            @unlink(storage_path('app/public/'.$district->image));
        }
        $district->image = $request->file('image')->store('districts','public');
    }

    $district->update([
        'province_id'=>$request->province_id,
        'name'=>$request->name
    ]);

    return response()->json(['success'=>true,'message'=>'District updated successfully']);
}

public function destroy($id)
{
    $d = District::findOrFail($id);

    if($d->image){
        @unlink(storage_path('app/public/'.$d->image));
    }

    $d->delete();

    return response()->json(['success'=>true,'message'=>'Deleted successfully']);
}

public function changeStatus($id)
{
    $d = District::findOrFail($id);
    $d->status = !$d->status;
    $d->save();

    return response()->json([
        'success'=>true,
        'message'=>$d->status ? 'Activated' : 'Inactivated'
    ]);
}
}