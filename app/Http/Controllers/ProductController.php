<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use App\Models\SubCategory;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.product.index', $this->formData());
    }

    public function manage()
    {
        $products = Product::with(['category', 'brand', 'unit'])->latest()->get();

        return view('admin.product.manage', compact('products'));
    }

    public function new(Request $request)
    {
        $data = $this->validateData($request);
        $attributes = Arr::except($data, ['colors', 'sizes', 'gallery']);
        $attributes['image'] = $request->file('image')->store('products', 'public');

        $product = Product::create($attributes);
        $product->colors()->sync($data['colors'] ?? []);
        $product->sizes()->sync($data['sizes'] ?? []);
        $this->saveGallery($request, $product);

        return back()->with('message', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $product->load(['colors', 'sizes', 'images']);

        return view('admin.product.edit', $this->formData() + compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request, $product);
        $attributes = Arr::except($data, ['colors', 'sizes', 'gallery', 'image']);

        if ($request->hasFile('image')) {
            $oldImage = $product->image;
            $attributes['image'] = $request->file('image')->store('products', 'public');
            Storage::disk('public')->delete($oldImage);
        }

        $product->update($attributes);
        $product->colors()->sync($data['colors'] ?? []);
        $product->sizes()->sync($data['sizes'] ?? []);

        if ($request->hasFile('gallery')) {
            Storage::disk('public')->delete($product->images->pluck('image')->all());
            $product->images()->delete();
            $this->saveGallery($request, $product);
        }

        return redirect()->route('product.manage')->with('message', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $files = $product->images->pluck('image')->push($product->image)->all();
        $product->delete();
        Storage::disk('public')->delete($files);

        return redirect()->route('product.manage')->with('message', 'Product deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'categories'    => Category::orderBy('name')->get(),
            'subCategories' => SubCategory::orderBy('name')->get(),
            'brands'        => Brand::orderBy('name')->get(),
            'units'         => Unit::orderBy('name')->get(),
            'colors'        => Color::orderBy('name')->get(),
            'sizes'         => Size::orderBy('name')->get(),
        ];
    }

    private function saveGallery(Request $request, Product $product): void
    {
        foreach ($request->file('gallery', []) as $file) {
            $product->images()->create(['image' => $file->store('products/gallery', 'public')]);
        }
    }

    private function validateData(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id'       => ['required', 'exists:categories,id'],
            'sub_category_id'   => ['required', Rule::exists('sub_categories', 'id')->where('category_id', $request->input('category_id'))],
            'brand_id'          => ['required', 'exists:brands,id'],
            'unit_id'           => ['required', 'exists:units,id'],
            'name'              => ['required', 'string', 'max:255'],
            'code'              => ['required', 'string', 'max:255', Rule::unique('products')->ignore($product)],
            'short_description' => ['required', 'string'],
            'long_description'  => ['nullable', 'string'],
            'regular_price'     => ['required', 'numeric', 'min:0', 'max:99999999'],
            'selling_price'     => ['required', 'numeric', 'min:0', 'lte:regular_price'],
            'stock'             => ['required', 'integer', 'min:0'],
            'colors'            => ['nullable', 'array'],
            'colors.*'          => ['exists:colors,id'],
            'sizes'             => ['nullable', 'array'],
            'sizes.*'           => ['exists:sizes,id'],
            'image'             => [$product ? 'nullable' : 'required', 'image', 'max:10048'],
            'gallery'           => ['nullable', 'array', 'max:6'],
            'gallery.*'         => ['image', 'max:10048'],
            'status'            => ['required', 'in:1,2'],
        ]);
    }
}