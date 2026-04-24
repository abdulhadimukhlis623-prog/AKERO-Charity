<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhoWeAre;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WhoWeAreController extends Controller
{
    /**
     * Display the Who We Are edit form
     */
    public function edit()
    {
        $data = WhoWeAre::first();
        
        if (!$data) {
            $data = WhoWeAre::create([
                'title' => 'Who We Are',
                'description' => 'Enter your organization description here...',
                'status' => 1,
                'slug' => Str::slug('Who We Are')
            ]);
        }

        return view('admin.who_we_are.edit', compact('data'));
    }

    /**
     * Update the Who We Are content
     */
    public function update(Request $request)
    {
        // Find or create data
        $data = WhoWeAre::first();
        
        if (!$data) {
            $data = WhoWeAre::create([
                'title' => '',
                'description' => '',
                'status' => 1
            ]);
        }

        // Validation rules
        $validated = $request->validate([
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:50|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'status' => 'nullable|boolean'
        ], [
            'title.required' => 'The title field is required.',
            'title.min' => 'The title must be at least 3 characters.',
            'description.required' => 'The description field is required.',
            'description.min' => 'The description must be at least 50 characters.',
            'image.image' => 'Please upload a valid image file.',
            'image.max' => 'Image size must be less than 2MB.'
        ]);

        // Handle image upload
        $imageName = $data->image;
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($data->image && file_exists(public_path('uploads/who_we_are/' . $data->image))) {
                unlink(public_path('uploads/who_we_are/' . $data->image));
            }
            
            // Upload new image with unique name
            $extension = $request->image->extension();
            $imageName = time() . '_' . Str::random(10) . '.' . $extension;
            $request->image->move(public_path('uploads/who_we_are'), $imageName);
        }

        // Update the data
        $data->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imageName,
            'status' => $request->has('status') ? 1 : 0,
            'slug' => Str::slug($validated['title'])
        ]);

        return redirect()
            ->route('admin.who-we-are.edit')
            ->with('success', 'Content updated successfully!');
    }

    /**
     * Preview the Who We Are page (for frontend)
     */
    public function show()
    {
        $data = WhoWeAre::first();
        
        if (!$data || !$data->status) {
            abort(404, 'Page not found');
        }
        
        return view('frontend.who_we_are', compact('data'));
    }
}