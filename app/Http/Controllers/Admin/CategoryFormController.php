<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\SubCategory;
use App\Models\Admin\CategoryForm;
use App\Models\Admin\CategoryFormField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryFormController extends Controller
{
    // GET /admin/category-forms
    public function index()
    {
        $categories = Category::with([
            'subcategories.form.fields'
        ])->orderBy('name')->get();

        return view('admin.pages.category_forms', compact('categories'));
    }

    // GET /admin/category-forms/{subcategory_id}/fields  (AJAX)
    public function fields($subcategoryId)
    {
        $form = CategoryForm::with('fields')
                            ->where('subcategory_id', $subcategoryId)
                            ->first();

        return response()->json([
            'fields' => $form?->fields ?? [],
        ]);
    }

    // POST /admin/category-forms/save
    public function save(Request $request)
    {
        $request->validate([
            'subcategory_id'       => 'required|exists:sub_categories,id',
            'fields'               => 'required|array',
            'fields.*.id'          => 'nullable|integer',
            'fields.*.label'       => 'required|string|max:100',
            'fields.*.type'        => 'required|in:text,textarea,number,select,multiselect,checkbox,radio,file,phone,email,date,url',
            'fields.*.is_required' => 'boolean',
            'fields.*.options'     => 'nullable|array',
        ]);

        $form = CategoryForm::firstOrCreate(
            ['subcategory_id' => $request->subcategory_id]
        );

        $existingIds = $form->fields()->pluck('id')->all();
        $keepIds = [];

        foreach ($request->fields as $index => $data) {
            $field = (!empty($data['id']) && in_array($data['id'], $existingIds))
                ? CategoryFormField::find($data['id'])
                : new CategoryFormField(['category_form_id' => $form->id]);

            $field->fill([
                'category_form_id' => $form->id,
                'name'             => Str::snake($data['label']),
                'label'            => $data['label'],
                'type'             => $data['type'],
                'options'          => $data['options'] ?? null,
                'is_required'      => $data['is_required'] ?? false,
                'sort_order'       => $index,
                'placeholder'      => $data['placeholder'] ?? null,
            ]);
            $field->save();

            $keepIds[] = $field->id;
        }

        CategoryFormField::where('category_form_id', $form->id)
            ->whereNotIn('id', $keepIds)
            ->delete();

        return response()->json(['status' => true]);
    }

    // DELETE /admin/category-forms/{id}
    public function destroy($id)
    {
        CategoryForm::findOrFail($id)->delete();
        return response()->json(['status' => true]);
    }
}