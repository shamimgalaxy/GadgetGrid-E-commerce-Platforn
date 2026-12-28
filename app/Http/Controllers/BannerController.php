<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index()
    {
        return $this->page(new Banner(['position' => 'slider', 'sort_order' => 0, 'status' => true]));
    }

    public function edit(Banner $banner)
    {
        return $this->page($banner);
    }

    public function store(Request $request)
    {
        Banner::create($this->data($request));

        return redirect()->route('banner.index')->with('message', 'Banner added.');
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $this->data($request);

        if (isset($data['image'])) {
            $this->deleteImage($banner);
        }

        $banner->update($data);

        return redirect()->route('banner.index')->with('message', 'Banner updated.');
    }

    public function destroy(Banner $banner)
    {
        $this->deleteImage($banner);
        $banner->delete();

        return redirect()->route('banner.index')->with('message', 'Banner deleted.');
    }

    private function page(Banner $banner)
    {
        return view('admin.banner.index', [
            'banner'  => $banner,
            'banners' => Banner::orderBy('position')->orderBy('sort_order')->latest('id')->get(),
        ]);
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'position'    => 'required|in:slider,side,promo',
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price_label' => 'nullable|string|max:50',
            'price'       => 'nullable|string|max:50',
            'link'        => 'nullable|string|max:255',
            'sort_order'  => 'required|integer|min:0',
            'status'      => 'required|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = $file->hashName();
            $file->move(public_path('upload/banner-images'), $name);
            $data['image'] = 'upload/banner-images/' . $name;
        }

        return $data;
    }

    private function deleteImage(Banner $banner): void
    {
        // Only remove uploaded files, never the template's own images
        if ($banner->image && str_starts_with($banner->image, 'upload/')) {
            File::delete(public_path($banner->image));
        }
    }
}