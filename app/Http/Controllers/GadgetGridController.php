<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use App\View\Components\HeaderSearch;
use Illuminate\Http\Request;

class GadgetGridController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::where('status', 1)
            ->with(['subCategories' => fn ($query) => $query->where('status', 1)->orderBy('name')])
            ->latest()
            ->take(6)
            ->get();

        $published = fn () => Product::where('status', 1)->with('category');

        $trendingProducts = $published()->latest()->take(8)->get();

        $bannerProducts = $published()->inRandomOrder()->take(2)->get();

        $offerProducts = $published()
            ->whereColumn('selling_price', '<', 'regular_price')
            ->orderByRaw('(regular_price - selling_price) / regular_price DESC')
            ->take(5)
            ->get();

        $bestDeals = $offerProducts->take(3);

        $newArrivals = $trendingProducts->take(3);

        $budgetProducts = $published()->orderBy('selling_price')->take(3)->get();

        $brands = Brand::where('status', 1)
            ->whereNotNull('image')
            ->orderBy('name')
            ->get();

        return view('website.home.index', compact(
            'featuredCategories',
            'trendingProducts',
            'bannerProducts',
            'offerProducts',
            'bestDeals',
            'newArrivals',
            'budgetProducts',
            'brands'
        ));
    }

    public function category(Request $request)
    {
        $categoryId    = $request->integer('category');
        $subCategoryId = $request->integer('sub_category');
        $search        = trim((string) $request->query('q'));
        $brandIds      = array_map('intval', (array) $request->query('brands', []));
        $minPrice      = $request->query('min_price');
        $maxPrice      = $request->query('max_price');

        $query = Product::where('status', 1)
            ->whereHas('category', fn ($q) => $q->where('status', 1))
            ->with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($subCategoryId, fn ($q) => $q->where('sub_category_id', $subCategoryId))
            ->when($search !== '', fn ($q) => HeaderSearch::applyTerm($q, $search))
            ->when($brandIds, fn ($q) => $q->whereIn('brand_id', $brandIds))
            ->when(is_numeric($minPrice), fn ($q) => $q->where('selling_price', '>=', $minPrice))
            ->when(is_numeric($maxPrice), fn ($q) => $q->where('selling_price', '<=', $maxPrice));

        match ($request->query('sort')) {
            'price_low'  => $query->orderBy('selling_price'),
            'price_high' => $query->orderByDesc('selling_price'),
            'name_az'    => $query->orderBy('name'),
            'name_za'    => $query->orderByDesc('name'),
            default      => $query->latest(),
        };

        $published = fn ($q) => $q->where('status', 1);

        $categories = Category::where('status', 1)
            ->withCount(['products' => $published])
            ->orderBy('name')
            ->get();

        $subCategories = $categoryId
            ? SubCategory::where('category_id', $categoryId)->where('status', 1)->orderBy('name')->get()
            : collect();

        $brands = Brand::where('status', 1)
            ->withCount(['products' => fn ($q) => $q->where('status', 1)
                ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))])
            ->orderBy('name')
            ->get();

        $title = $subCategoryId
            ? SubCategory::find($subCategoryId)?->name
            : Category::find($categoryId)?->name;

        return view('website.category.index', [
            'products'      => $query->paginate(12)->withQueryString(),
            'categories'    => $categories,
            'subCategories' => $subCategories,
            'brands'        => $brands,
            'brandIds'      => $brandIds,
            'categoryId'    => $categoryId,
            'subCategoryId' => $subCategoryId,
            'title'         => $title ?? 'All Products',
        ]);
    }

    public function detail(Request $request)
    {
        $product = Product::where('status', 1)
            ->with(['category', 'subCategory', 'brand', 'unit', 'colors', 'sizes', 'images'])
            ->findOrFail($request->integer('product'));

        $relatedProducts = Product::where('status', 1)
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('website.detail.index', compact('product', 'relatedProducts'));
    }
}