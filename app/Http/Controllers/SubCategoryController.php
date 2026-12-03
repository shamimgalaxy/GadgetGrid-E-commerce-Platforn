<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SubCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.sub-category.index', compact('categories'));
    }

    public function manage()
    {
        $subCategories = SubCategory::with('category')->latest()->get();

        return view('admin.sub-category.manage', compact('subCategories'));
    }

    public function new(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sub-categories', 'public');
        }

        SubCategory::create($data);

        return back()->with('message', 'Sub category created successfully.');
    }

    public function edit(SubCategory $subCategory)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.sub-category.edit', compact('subCategory', 'categories'));
    }

    public function update(Request $request, SubCategory $subCategory)
    {
        $data = $this->validateData($request, $subCategory);

        if ($request->hasFile('image')) {
            $oldImage = $subCategory->image;
            $data['image'] = $request->file('image')->store('sub-categories', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $subCategory->update($data);

        return redirect()->route('sub-category.manage')->with('message', 'Sub category updated successfully.');
    }

    public function destroy(SubCategory $subCategory)
    {
        $image = $subCategory->image;
        $subCategory->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('sub-category.manage')->with('message', 'Sub category deleted successfully.');
    }

    private function validateData(Request $request, ?SubCategory $subCategory = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255', Rule::unique('sub_categories')->where('category_id', $request->input('category_id'))->ignore($subCategory)],
            'description' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'status'      => ['required', 'in:1,2'],
        ]);
    }
}