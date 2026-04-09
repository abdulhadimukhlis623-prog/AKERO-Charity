<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Project;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // Index
    public function index()
    {
        $galleries = Gallery::with(['category','project'])->latest()->get();
        return view('admin.gallery.index', compact('galleries'));
    }

    // Create Page
    public function create()
    {
        $categories = Category::all();
        return view('admin.gallery.create', compact('categories'));
    }

    // Store Gallery
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'project_id' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png',
        ]);

        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $file) {
                $name = time().'_'.$key.'.'.$file->getClientOriginalExtension();
                $file->move(public_path('uploads/gallery'), $name);
                $images[] = 'uploads/gallery/'.$name;
            }
        }

        Gallery::create([
            'category_id' => $request->category_id,
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'cover_image' => $images[0] ?? null,
            'images' => $images,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('gallery.index')->with('success','Gallery created successfully');
    }

    // Show Gallery
    public function show(Gallery $gallery)
    {
        return view('admin.gallery.show', compact('gallery'));
    }

    // Edit Page
    public function edit(Gallery $gallery)
    {
        $categories = Category::all();
        return view('admin.gallery.edit', compact('gallery', 'categories'));
    }

    // Update Gallery
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'category_id' => 'required',
            'project_id' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png',
        ]);

        $images = $gallery->images ?? []; // preserve existing images

        // Add new uploaded images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $file) {
                $name = time().'_'.$key.'.'.$file->getClientOriginalExtension();
                $file->move(public_path('uploads/gallery'), $name);
                $images[] = 'uploads/gallery/'.$name;
            }
        }

        $gallery->update([
            'category_id' => $request->category_id,
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'images' => $images,
            'cover_image' => $images[0] ?? null,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('gallery.index')->with('success','Gallery updated successfully');
    }

    // Delete Gallery
    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return back()->with('success','Gallery deleted successfully');
    }

    // AJAX: get projects by category
    public function getProjects($category_id)
    {
        $projects = Project::where('category_id', $category_id)
            ->where('status', 1) // only active projects
            ->select('id','title')
            ->get();

        return response()->json($projects);
    }
}