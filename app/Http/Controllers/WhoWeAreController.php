<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhoWeAre;

class WhoWeAreController extends Controller
{
    public function edit()
    {
        $data = WhoWeAre::first();

        if (!$data) {
            $data = WhoWeAre::create([
                'title' => '',
                'description' => '',
                'status' => 1
            ]);
        }

        return view('admin.who_we_are.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $data = WhoWeAre::first();

        if (!$data) {
            return back()->with('error', 'Data not found!');
        }

        // ✅ Full Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'status' => 'nullable|boolean'
        ]);

        $imageName = $data->image;

        // ✅ Upload Image
        if ($request->hasFile('image')) {

            // delete old image
            if ($data->image && file_exists(public_path('uploads/who_we_are/' . $data->image))) {
                unlink(public_path('uploads/who_we_are/' . $data->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/who_we_are'), $imageName);
        }

        // ✅ Update Data
        $data->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
            'status' => $request->status ? 1 : 0
        ]);

        return back()->with('success', 'Updated Successfully!');
    }
}