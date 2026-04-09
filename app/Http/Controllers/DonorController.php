<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\Category;
use App\Models\DonationSetting;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonorController extends Controller
{
    public function index()
    {
        $donors = Donor::with(['category','province'])->latest()->get();
        $categories = Category::all();
        $provinces = Province::all();

        return view('admin.donors.index', compact('donors','categories','provinces'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'category_id' => 'required',
                'name' => 'required|min:3',
                'email' => 'nullable|email|unique:donors,email',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            $data = $request->all();

            if($request->hasFile('photo')){
                $data['photo'] = $request->file('photo')->store('donors','public');
            }

            $data['status'] = 1;

            Donor::create($data);

            return response()->json(['success'=>true,'message'=>'Donor added successfully']);

        } catch (\Exception $e){
            return response()->json(['success'=>false,'message'=>$e->getMessage()]);
        }
    }

    public function edit($id)
    {
        return response()->json(Donor::findOrFail($id));
    }

    public function update(Request $request,$id)
    {
        try {

            $donor = Donor::findOrFail($id);

            $request->validate([
                'category_id' => 'required',
                'name' => 'required|min:3',
                'email' => 'nullable|email|unique:donors,email,'.$id,
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            $data = $request->all();

            if($request->hasFile('photo')){
                if($donor->photo){
                    Storage::disk('public')->delete($donor->photo);
                }
                $data['photo'] = $request->file('photo')->store('donors','public');
            }

            $donor->update($data);

            return response()->json(['success'=>true,'message'=>'Updated successfully']);

        } catch (\Exception $e){
            return response()->json(['success'=>false,'message'=>$e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $d = Donor::findOrFail($id);

        if($d->photo){
            Storage::disk('public')->delete($d->photo);
        }

        $d->delete();

        return response()->json(['success'=>true,'message'=>'Deleted successfully']);
    }

    public function changeStatus($id)
{
    $d = Donor::findOrFail($id);

    $d->status = !$d->status;
    $d->save();

    return response()->json([
        'success' => true,
        'message' => $d->status ? 'Activated' : 'Inactivated'
    ]);
}

    public function show($id)
    {
        $donor = Donor::with(['category','province'])->findOrFail($id);
        return view('admin.donors.show', compact('donor'));
    }

    public function DonationSettingEdit()
    {
        $setting = DonationSetting::first();

        if (!$setting) {
            $setting = DonationSetting::create([
                'bank_name' => '',
                'account_name' => '',
                'account_number' => '',
            ]);
        }

        return view('admin.donors.DonationSetting_Edit', compact('setting'));
    }

   public function DonationSettingUpdate(Request $request)
{
    $request->validate([
        'bank_name' => 'required|min:3',
        'account_name' => 'required|min:3',
        'account_number' => 'required|numeric',
        'account_currency' => 'required'
    ]);

    $setting = DonationSetting::first();

    if(!$setting){
        $setting = new DonationSetting();
    }

    $setting->update($request->all());

    return back()->with('success','Updated successfully.');
}

}