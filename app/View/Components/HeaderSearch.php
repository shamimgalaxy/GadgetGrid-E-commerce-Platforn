<?php

namespace App\View\Components;

use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\View\Component;

class HeaderSearch extends Component
{
    /** Keep the route actions from being exposed as view variables. */
    protected $except = ['results', 'suggest'];

    public function render()
    {
        return view('components.header-search', [
            'categories' => Category::with('subCategories')->orderBy('name')->get(),
        ]);
    }

    /** Full results page: /search?q=...&scope=c-1 */
    public function results(Request $request)
    {
        [$term, $scope] = $this->input($request);

        $products = $this->query($term, $scope)
            ->with('category')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('website.search.results', compact('products', 'term'));
    }

    /** JSON for the live dropdown. */
    public function suggest(Request $request)
    {
        [$term, $scope] = $this->input($request);

        if (mb_strlen($term) < 2) {
            return response()->json(['categories' => [], 'products' => []]);
        }

        [$type, $id] = $this->parseScope($scope);
        $like = $this->like($term);

        $categories = collect();

        if (! $type) {
            $categories = Category::where('name', 'like', $like)->take(3)->get()
                ->map(fn ($category) => [
                    'name' => $category->name,
                    'label' => 'Category',
                    'image' => $this->image($category->image),
                    'url' => route('product-category', ['category' => $category->id]),
                ]);
        }

        $subCategories = SubCategory::where('name', 'like', $like)
            ->when($type === 'c', fn ($query) => $query->where('category_id', $id))
            ->when($type === 's', fn ($query) => $query->where('id', $id))
            ->take(3)->get()
            ->map(fn ($sub) => [
                'name' => $sub->name,
                'label' => 'Sub category',
                'image' => $this->image($sub->image),
                'url' => route('product-category', ['category' => $sub->category_id, 'sub_category' => $sub->id]),
            ]);

        $products = $this->query($term, $scope)->latest('id')->take(6)->get()
            ->map(fn ($product) => [
                'name' => $product->name,
                'label' => '৳' . number_format($product->selling_price, 2),
                'image' => $this->image($product->image),
                'url' => route('product-detail', ['product' => $product->id]),
            ]);

        return response()->json([
            'categories' => $categories->concat($subCategories)->values(),
            'products' => $products->values(),
        ]);
    }

    private function input(Request $request): array
    {
        return [
            mb_substr(trim((string) $request->query('q', '')), 0, 100),
            (string) $request->query('scope', ''),
        ];
    }

    /** "c-3" = category 3, "s-7" = sub category 7, anything else = all. */
    private function parseScope(string $scope): array
    {
        return preg_match('/^([cs])-(\d+)$/', $scope, $m) ? [$m[1], (int) $m[2]] : [null, null];
    }

    private function like(string $term): string
    {
        return '%' . addcslashes($term, '%_\\') . '%';
    }

    private function image(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }

    private function query(string $term, string $scope)
    {
        [$type, $id] = $this->parseScope($scope);

        return Product::query()
            ->when($type === 'c', fn ($query) => $query->where('category_id', $id))
            ->when($type === 's', fn ($query) => $query->where('sub_category_id', $id))
            ->when($term !== '', function ($query) use ($term) {
                $like = $this->like($term);

                $query->where(function ($query) use ($like) {
                    $query->where('name', 'like', $like)
                        ->orWhereIn('category_id', Category::where('name', 'like', $like)->select('id'))
                        ->orWhereIn('sub_category_id', SubCategory::where('name', 'like', $like)->select('id'))
                        ->orWhereHas('brand', fn ($brand) => $brand->where('name', 'like', $like));
                });
            });
    }
}