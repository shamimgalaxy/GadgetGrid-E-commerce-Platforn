<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    public function index()
    {
        return view('admin.brand.index');
    }

    public function manage()
    {
        $brands = Brand::latest()->get();

        return view('admin.brand.manage', compact('brands'));
    }

    public function new(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        Brand::create($data);

        return back()->with('message', 'Brand created successfully.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brand.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $this->validateData($request, $brand);

        if ($request->hasFile('image')) {
            $oldImage = $brand->image;
            $data['image'] = $request->file('image')->store('brands', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $brand->update($data);

        return redirect()->route('brand.manage')->with('message', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        if (\App\Models\Product::where('brand_id', $brand->id)->exists()) {
    return back()->with('message', 'This brand has products. Delete or move them first.');
}
        $image = $brand->image;
        $brand->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('brand.manage')->with('message', 'Brand deleted successfully.');
    }

    private function validateData(Request $request, ?Brand $brand = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('brands', 'name')->ignore($brand)],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'status'      => ['required', 'in:1,2'],
        ]);
    }
}