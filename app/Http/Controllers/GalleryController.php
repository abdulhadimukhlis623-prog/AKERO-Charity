<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // Index with all data for AJAX
    public function index()
    {
        $galleries = Gallery::with(['category', 'project'])->latest()->get();
        $categories = Category::all();
        return view('admin.gallery.index', compact('galleries', 'categories'));
    }

    // Get single gallery data for editing
    public function getGalleryData($id)
    {
        $gallery = Gallery::with(['category', 'project'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'gallery' => $gallery
        ]);
    }

    // AJAX Store
    public function ajaxStore(Request $request)
    {
        try {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'project_id' => 'required|exists:projects,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:0,1',
                'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048'
            ]);

            $images = [];

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $key => $file) {
                    $name = time() . '_' . $key . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/gallery'), $name);
                    $images[] = 'uploads/gallery/' . $name;
                }
            }

            $gallery = Gallery::create([
                'category_id' => $request->category_id,
                'project_id' => $request->project_id,
                'title' => $request->title,
                'description' => $request->description,
                'cover_image' => $images[0] ?? null,
                'images' => $images,
                'status' => $request->status,
            ]);

            $gallery->load(['category', 'project']);

            return response()->json([
                'success' => true,
                'message' => 'Gallery created successfully',
                'gallery' => $gallery
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->getMessage()
            ], 422);
        }
    }

    // AJAX Update
    public function ajaxUpdate(Request $request, $id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'project_id' => 'required|exists:projects,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:0,1',
                'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048'
            ]);

            $images = $gallery->images ?? [];

            // Add new uploaded images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $key => $file) {
                    $name = time() . '_' . $key . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/gallery'), $name);
                    $images[] = 'uploads/gallery/' . $name;
                }
            }

            $gallery->update([
                'category_id' => $request->category_id,
                'project_id' => $request->project_id,
                'title' => $request->title,
                'description' => $request->description,
                'images' => $images,
                'cover_image' => !empty($images) ? $images[0] : null,
                'status' => $request->status,
            ]);

            $gallery->load(['category', 'project']);

            return response()->json([
                'success' => true,
                'message' => 'Gallery updated successfully',
                'gallery' => $gallery
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->getMessage()
            ], 422);
        }
    }

    // Remove single image from gallery
    public function removeImage($galleryId, $imageIndex)
    {
        try {
            $gallery = Gallery::findOrFail($galleryId);
            $images = $gallery->images;
            
            if (isset($images[$imageIndex])) {
                // Delete physical file
                $filePath = public_path($images[$imageIndex]);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                
                // Remove from array
                array_splice($images, $imageIndex, 1);
                
                // Update cover image if needed
                $coverImage = !empty($images) ? $images[0] : null;
                
                $gallery->update([
                    'images' => $images,
                    'cover_image' => $coverImage
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Image removed successfully',
                    'images' => $images,
                    'cover_image' => $coverImage
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Image not found'
            ], 404);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // AJAX Delete
    public function ajaxDelete($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            
            // Delete all images from storage
            if ($gallery->images) {
                foreach ($gallery->images as $image) {
                    $filePath = public_path($image);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }
            
            $gallery->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Gallery deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // AJAX: get projects by category
    public function getProjects($category_id)
    {
        $projects = Project::where('category_id', $category_id)
            ->where('status', 1)
            ->select('id', 'title')
            ->get();

        return response()->json($projects);
    }
    // Show Gallery - Return JSON for AJAX
public function show(Gallery $gallery)
{
    $gallery->load(['category', 'project']);
    return response()->json([
        'success' => true,
        'gallery' => $gallery
    ]);
}
}