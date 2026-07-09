<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('posts')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.blog.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status', true);
        $data['slug'] = BlogCategory::generateUniqueSlug($data['name']);

        $category = BlogCategory::create($data);
        $category->posts_count = 0;

        return response()->json([
            'success' => true,
            'message' => 'Category created.',
            'category' => $category,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status', true);

        if ($data['name'] !== $category->name) {
            $data['slug'] = BlogCategory::generateUniqueSlug($data['name'], $category->id);
        }

        $category->update($data);
        $category->loadCount('posts');

        return response()->json([
            'success' => true,
            'message' => 'Category updated.',
            'category' => $category,
        ]);
    }

    public function delete($id)
    {
        BlogCategory::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }
}
