<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    // ✅ SHOW ALL (ACTIVE + INACTIVE)
    public function index()
    {
        $categories = Category::orderBy('id','desc')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'name' => 'required|min:3|unique:categories,name',
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            $image = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image')->store('categories', 'public');
            }

            Category::create([
                'name' => $request->name,
                'description' => $request->description,
                'image' => $image,
                'status' => 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category added successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: '.$e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        return response()->json(Category::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        try {

            $category = Category::findOrFail($id);

            $request->validate([
                'name' => 'required|min:3|unique:categories,name,' . $id,
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($request->hasFile('image')) {

                if ($category->image && file_exists(storage_path('app/public/'.$category->image))) {
                    unlink(storage_path('app/public/'.$category->image));
                }

                $category->image = $request->file('image')->store('categories', 'public');
            }

            $category->update([
                'name' => $request->name,
                'description' => $request->description
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update Error: '.$e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $c = Category::findOrFail($id);

        if ($c->image && file_exists(storage_path('app/public/'.$c->image))) {
            unlink(storage_path('app/public/'.$c->image));
        }

        $c->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }

    public function changeStatus($id)
    {
        $c = Category::findOrFail($id);

        $c->status = $c->status == 1 ? 0 : 1;
        $c->save();

        return response()->json([
            'success' => true,
            'message' => $c->status ? 'Activated' : 'Inactivated'
        ]);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.view', compact('category'));
    }
}