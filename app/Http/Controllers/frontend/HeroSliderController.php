<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSlider;

class HeroSliderController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::latest()->get();
        return view('admin.hero.index', compact('sliders'));
    }

    // ADD THIS METHOD - For AJAX edit request
    public function edit($id)
    {
        $slider = HeroSlider::findOrFail($id);
        
        if (request()->ajax()) {
            return response()->json([
                'id' => $slider->id,
                'title' => $slider->title,
                'subtitle' => $slider->subtitle,
                'description' => $slider->description,
                'button_text' => $slider->button_text,
                'button_link' => $slider->button_link,
                'status' => $slider->status,
                'image' => $slider->image
            ]);
        }
        
        return view('admin.hero.edit', compact('slider'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'status' => 'boolean'
        ]);

        $imagePath = $request->file('image')->store('hero', 'public');

        $slider = HeroSlider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image' => $imagePath,
            'status' => $request->status ?? 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hero Slider Created Successfully',
            'slider' => $slider
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $slider = HeroSlider::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'status' => 'boolean'
        ]);

        $imagePath = $slider->image;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($slider->image && \Storage::disk('public')->exists($slider->image)) {
                \Storage::disk('public')->delete($slider->image);
            }
            $imagePath = $request->file('image')->store('hero', 'public');
        }

        $slider->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image' => $imagePath,
            'status' => $request->status ?? 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hero Slider Updated Successfully',
            'slider' => $slider
        ]);
    }

    public function destroy($id)
    {
        $slider = HeroSlider::findOrFail($id);
        
        // Delete image file
        if ($slider->image && \Storage::disk('public')->exists($slider->image)) {
            \Storage::disk('public')->delete($slider->image);
        }
        
        $slider->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slider Deleted Successfully'
        ]);
    }

    public function toggleStatus(Request $request, $id)
    {
        $slider = HeroSlider::findOrFail($id);
        $slider->status = $request->status;
        $slider->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }
}