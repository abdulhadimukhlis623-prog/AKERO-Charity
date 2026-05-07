<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('user')->latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    // STORE (AJAX)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:blogs,title',
            'content' => 'required|min:10',
            'published_at' => 'required|date',
            'image' => 'required|image|max:5000'
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog = Blog::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog created successfully',
            'data' => $blog
        ]);
    }

    // EDIT DATA
    public function edit(Blog $blog)
    {
        return response()->json($blog);
    }

    // UPDATE
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|unique:blogs,title,' . $blog->id,
            'content' => 'required|min:10',
            'published_at' => 'required|date',
            'image' => 'nullable|image|max:5000'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }

            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog updated successfully'
        ]);
    }

    // DELETE
    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully'
        ]);
    }

  public function show(Blog $blog)
{
    if (request()->ajax()) {
        return response()->json([
            'success' => true,
            'id' => $blog->id,
            'title' => $blog->title,
            'content' => $blog->content,
            'image' => $blog->image,
            'published_at' => $blog->published_at->format('F d, Y'),
            'author' => $blog->user->name ?? 'Admin',
            'views' => $blog->views ?? 0
        ]);
    }
    
    return view('admin.blogs.show', compact('blog'));
}
}