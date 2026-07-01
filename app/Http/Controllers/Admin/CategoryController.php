<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Category;
use App\Models\AdsPost;
use Illuminate\Support\Str;
use App\Models\Admin\SubCategory;

class CategoryController extends Controller
{
    // ====================================
    // INDEX
    // ====================================

    public function category()
    {
        $categories = Category::with('subcategories', 'ads')->latest()->get();

        return view(
            'admin.pages.category',
            compact('categories')
        );
    }

    // ====================================
    // STORE
    // ====================================

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
        ]);

        $category = Category::create([
            'name'        => $request->name,
            'description' => $request->description,
            'slug'        => Str::slug($request->name),
            'icon'        => $request->icon,        // e.g. "fa-solid fa-tag"
            'icon_color'  => $request->icon_color ?? '#4338ca',
        ]);

        // SUB CATEGORIES
        if ($request->subcategories) {
            foreach ($request->subcategories as $sub) {
                if ($sub) {
                    SubCategory::create([
                        'category_id' => $category->id,
                        'name'        => $sub,
                        'slug'        => Str::slug($sub),
                    ]);
                }
            }
        }

        return response()->json(['status' => true]);
    }

    // ====================================
    // UPDATE
    // ====================================

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
        ]);

        $category->name        = $request->name;
        $category->description = $request->description;
        $category->slug        = Str::slug($request->name);
        $category->icon        = $request->icon;
        $category->icon_color  = $request->icon_color ?? $category->icon_color ?? '#4338ca';
        $category->save();

        // REMOVE OLD SUB CATEGORIES
        SubCategory::where('category_id', $category->id)->delete();

        // ADD NEW
        if ($request->subcategories) {
            foreach ($request->subcategories as $sub) {
                if ($sub) {
                    SubCategory::create([
                        'category_id' => $category->id,
                        'name'        => $sub,
                        'slug'        => Str::slug($sub),
                    ]);
                }
            }
        }

        return response()->json(['status' => true]);
    }

    // ====================================
    // DELETE
    // ====================================

    public function delete($id)
    {
        $category = Category::findOrFail($id);

        // Image wala purana code hata diya —
        // ab koi file disk pe nahi hai

        $category->delete();

        return response()->json(['status' => true]);
    }

    // ====================================
    // CATEGORY ADS
    // ====================================

    public function ads($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $ads = AdsPost::where('category_id', $category->id)
                      ->latest()
                      ->paginate(20);

        return view(
            'admin.pages.ads',
            compact('category', 'ads')
        );
    }

    // ====================================
    // STAR / FEATURE POSITION
    // ====================================

    public function star(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $position = $request->position;

        // REMOVE FEATURED
        if (!$position) {
            $category->update([
                'is_featured'   => 0,
                'featured_order' => null,
            ]);

            return response()->json(['status' => true]);
        }

        // POSITION VALIDATION
        if ($position > 8) {
            return response()->json(['status' => false]);
        }

        // CHECK EXISTING POSITION — SWAP IF TAKEN
        $existing = Category::where('featured_order', $position)
                             ->where('id', '!=', $category->id)
                             ->first();

        if ($existing) {
            $existing->update([
                'featured_order' => $category->featured_order,
                'is_featured'   => $category->featured_order ? 1 : 0,
            ]);
        }

        // UPDATE CURRENT
        $category->update([
            'is_featured'   => 1,
            'featured_order' => $position,
        ]);

        return response()->json(['status' => true]);
    }
    public function reorder(Request $request)
{
    $request->validate([
        'ids'   => 'required|array',
        'ids.*' => 'integer|exists:categories,id',
    ]);

    foreach ($request->ids as $index => $id) {
        Category::where('id', $id)->update([
            'is_featured'    => 1,
            'featured_order' => $index + 1,
        ]);
    }

    return response()->json(['status' => true]);
}
}