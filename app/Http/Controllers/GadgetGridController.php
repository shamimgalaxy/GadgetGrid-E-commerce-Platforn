<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;




class GadgetGridController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::where('status', 1)
            ->with(['subCategories' => fn($query) => $query->where('status', 1)->orderBy('name')])
            ->latest()
            ->take(6)
            ->get();

        $published = fn() => Product::where('status', 1)->with('category');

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
        $categories = Category::where('status', 1)
            ->withCount(['products' => fn($query) => $query->where('status', 1)])
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 1)
            ->whereHas('category', fn($query) => $query->where('status', 1))
            ->when($request->integer('category'), fn($query, $id) => $query->where('category_id', $id))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('website.category.index', compact('categories', 'products'));
    }
    public function detail()
    {
        return view("website.detail.index");
    }

    //end function
}
