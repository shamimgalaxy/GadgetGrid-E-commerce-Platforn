<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.index');
    }

    public function add()
    {
        return view('admin.category.create');
    }

    public function manage()
    {
        $categories = Category::latest()->get();

        return view('admin.category.manage', compact('categories'));
    }

    public function new(Request $request)
    {
        $data = $this->validateCategory($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return back()->with('message', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validateCategory($request, $category);

        if ($request->hasFile('image')) {
            $oldImage = $category->image;
            $data['image'] = $request->file('image')->store('categories', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $category->update($data);

        return redirect()->route('category.manage')->with('message', 'Category updated successfully.');
    }

   public function destroy(Category $category)
{
    if ($category->subCategories()->exists()) {
        return redirect()->route('category.manage')->with('message', 'Delete its sub categories first.');
    }

    $image = $category->image;
    $category->delete();

    if ($image) {
        Storage::disk('public')->delete($image);
    }

    return redirect()->route('category.manage')->with('message', 'Category deleted successfully.');
}

    private function validateCategory(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category)],
            'description' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'status'      => ['required', 'in:1,2'],
        ]);
    }
}