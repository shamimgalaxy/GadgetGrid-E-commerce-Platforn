<?php

/*
 | Header search in one file. Results are shown by the existing category page.
 | routes/web.php:
 |     Route::get('/search/suggest', [\App\View\Components\HeaderSearch::class, 'suggest'])
 |         ->middleware('throttle:90,1')->name('search.suggest');
 | Header view: <x-header-search />
 */

namespace App\View\Components;

use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class HeaderSearch extends Component
{
    private const PUBLISHED = 1;

    public $categories;
    public int $categoryId = 0;
    public int $subId = 0;
    public string $selected = 'All';

    /** Header search bar. */
    public function render()
    {
        $this->categories = Category::where('status', self::PUBLISHED)
            ->with(['subCategories' => fn ($q) => $q->where('status', self::PUBLISHED)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $this->categoryId = (int) request()->query('category');
        $this->subId = (int) request()->query('sub_category');

        foreach ($this->categories as $category) {
            if ($category->id === $this->categoryId) {
                $this->selected = $category->name;
            }
            if ($sub = $category->subCategories->firstWhere('id', $this->subId)) {
                $this->selected = $sub->name;
            }
        }

        return self::BAR;
    }

    /** Live suggestions for the header dropdown. */
    public function suggest(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $term = trim($data['q'] ?? '');

        if (mb_strlen($term) < 2) {
            return response()->json(['categories' => [], 'subCategories' => [], 'products' => []]);
        }

        $like = self::like($term);
        $categoryId = $data['category'] ?? null;
        $subId = $data['sub'] ?? null;

        $categories = Category::where('status', self::PUBLISHED)
            ->where('name', 'like', $like)
            ->when($categoryId, fn ($q) => $q->whereKey($categoryId))
            ->when($subId, fn ($q) => $q->whereHas('subCategories', fn ($s) => $s->whereKey($subId)))
            ->limit(3)->get()
            ->map(fn ($c) => [
                'name' => $c->name,
                'image' => self::image($c->image),
                'url' => route('product-category', ['category' => $c->id]),
            ]);

        $subCategories = SubCategory::with('category')
            ->where('status', self::PUBLISHED)
            ->whereHas('category', fn ($q) => $q->where('status', self::PUBLISHED))
            ->where('name', 'like', $like)
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($subId, fn ($q) => $q->whereKey($subId))
            ->limit(4)->get()
            ->map(fn ($s) => [
                'name' => $s->name,
                'meta' => $s->category->name,
                'image' => self::image($s->image),
                'url' => route('product-category', ['category' => $s->category_id, 'sub_category' => $s->id]),
            ]);

        $products = $this->products($term, $categoryId, $subId)
            ->with('category')
            ->limit(6)->get()
            ->map(fn ($p) => [
                'name' => $p->name,
                'meta' => $p->category->name,
                'image' => self::image($p->image),
                'price' => (float) $p->selling_price,
                'regularPrice' => (float) $p->regular_price,
                'url' => route('product-detail', ['product' => $p->id]),
            ]);

        return response()->json(compact('categories', 'subCategories', 'products'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'sub' => ['nullable', 'integer'],
        ]);
    }

    private function products(string $term, $categoryId, $subId): Builder
    {
        return Product::query()
            ->where('status', self::PUBLISHED)
            ->whereHas('category', fn ($q) => $q->where('status', self::PUBLISHED))
            ->whereHas('subCategory', fn ($q) => $q->where('status', self::PUBLISHED))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($subId, fn ($q) => $q->where('sub_category_id', $subId))
            ->when($term !== '', fn ($q) => self::applyTerm($q, $term))
            ->latest();
    }

    /** Used by the suggestions and the category page, so both find the same products. */
    public static function applyTerm(Builder $query, string $term): void
    {
        $like = self::like($term);

        $query->where(fn ($q) => $q
            ->where('name', 'like', $like)
            ->orWhere('code', 'like', $like)
            ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like))
            ->orWhereHas('subCategory', fn ($s) => $s->where('name', 'like', $like))
            ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like)));
    }

    /** Treat % and _ typed by the visitor as normal characters. */
    private static function like(string $term): string
    {
        return '%'.addcslashes($term, '%_\\').'%';
    }

    /** Works for files under public/ and files on the "public" storage disk. */
    public static function image(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        return file_exists(public_path($path)) ? asset($path) : asset('storage/'.$path);
    }

    private const BAR = <<<'BLADE'
<div class="main-menu-search">
    <form class="navbar-search search-style-5 hs" action="{{ route('product-category') }}" method="GET"
          data-suggest="{{ route('search.suggest') }}" autocomplete="off">
        <input type="hidden" name="category" value="{{ $categoryId ?: '' }}" @disabled(!$categoryId)>
        <input type="hidden" name="sub_category" value="{{ $subId ?: '' }}" @disabled(!$subId)>

        <div class="search-select hs-select">
            <button type="button" class="hs-toggle" aria-expanded="false">
                <span class="hs-label">{{ $selected }}</span>
                <i class="lni lni-chevron-down"></i>
            </button>
            <div class="hs-panel hs-menu" hidden>
                <button type="button" class="hs-row hs-option" data-label="All">All categories</button>
                @foreach ($categories as $category)
                    <button type="button" class="hs-row hs-option" data-category="{{ $category->id }}" data-label="{{ $category->name }}">
                        @if ($category->image)
                            <img src="{{ \App\View\Components\HeaderSearch::image($category->image) }}" alt="" loading="lazy">
                        @endif
                        <strong>{{ $category->name }}</strong>
                    </button>
                    @foreach ($category->subCategories as $sub)
                        <button type="button" class="hs-row hs-option hs-child" data-category="{{ $category->id }}" data-sub="{{ $sub->id }}" data-label="{{ $sub->name }}">
                            @if ($sub->image)
                                <img src="{{ \App\View\Components\HeaderSearch::image($sub->image) }}" alt="" loading="lazy">
                            @endif
                            <span>{{ $sub->name }}</span>
                        </button>
                    @endforeach
                @endforeach
            </div>
        </div>

        <div class="search-input">
            <input type="search" name="q" value="{{ request()->query('q') }}" placeholder="Search products" aria-label="Search products" maxlength="100">
        </div>

        <div class="search-btn">
            <button type="submit" aria-label="Search"><i class="lni lni-search-alt"></i></button>
        </div>

        <div class="hs-panel hs-results" hidden aria-live="polite"></div>
    </form>
</div>

@once
<style>
    .hs{position:relative;overflow:visible!important}
    .hs-select{position:relative}
    .hs-toggle{display:flex;align-items:center;justify-content:space-between;gap:8px;width:130px;height:100%;min-height:44px;padding:0 12px;border:0;background:transparent;color:#081828;font-size:14px}
    .hs-label{overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
    .hs-panel{position:absolute;top:calc(100% + 6px);z-index:1050;max-height:420px;overflow-y:auto;padding:6px;background:#fff;border:1px solid #e6e6e6;border-radius:6px;box-shadow:0 12px 28px rgba(8,24,40,.14);text-align:left}
    .hs-panel[hidden]{display:none}
    .hs-menu{left:0;width:260px}
    .hs-results{left:0;right:0;min-width:280px}
    .hs-row{display:flex;align-items:center;gap:10px;width:100%;padding:7px 8px;border:0;border-radius:4px;background:transparent;color:#081828;font-size:14px;line-height:1.35;text-align:left;text-decoration:none}
    .hs-row:hover,.hs-row:focus-visible{background:#eef5ff;color:#0167f3}
    .hs-row img,.hs-thumb{flex:0 0 38px;width:38px;height:38px;object-fit:cover;border-radius:4px;background:#f2f4f7}
    .hs-child{padding-left:28px}
    .hs-text{flex:1;min-width:0}
    .hs-text span,.hs-text small{display:block;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
    .hs-text small{color:#667085}
    .hs-price{text-align:right;white-space:nowrap;font-weight:600}
    .hs-price del{display:block;color:#98a2b3;font-weight:400;font-size:12px}
    .hs-heading{margin:8px 8px 4px;color:#667085;font-size:13px}
    .hs-empty{padding:12px 8px;color:#667085;font-size:14px}
</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form.hs').forEach(form => {
        const input = form.querySelector('input[name="q"]');
        const category = form.querySelector('input[name="category"]');
        const sub = form.querySelector('input[name="sub_category"]');
        const toggle = form.querySelector('.hs-toggle');
        const menu = form.querySelector('.hs-menu');
        const results = form.querySelector('.hs-results');
        let timer, controller;

        const showMenu = open => {
            menu.hidden = !open;
            toggle.setAttribute('aria-expanded', open);
        };

        const el = (tag, className, text) => {
            const node = document.createElement(tag);
            if (className) node.className = className;
            if (text !== undefined) node.textContent = text;
            return node;
        };

        const money = value => '৳' + value.toLocaleString('en-BD');

        const row = item => {
            const link = el('a', 'hs-row');
            link.href = item.url;
            const thumb = el(item.image ? 'img' : 'span', 'hs-thumb');
            if (item.image) { thumb.src = item.image; thumb.alt = ''; }
            const text = el('span', 'hs-text');
            text.append(el('span', '', item.name));
            if (item.meta) text.append(el('small', '', item.meta));
            link.append(thumb, text);
            if (item.price !== undefined) {
                const price = el('span', 'hs-price', money(item.price));
                if (item.regularPrice > item.price) price.append(el('del', '', money(item.regularPrice)));
                link.append(price);
            }
            return link;
        };

        const render = data => {
            results.replaceChildren();
            [['Categories', data.categories], ['Subcategories', data.subCategories], ['Products', data.products]]
                .forEach(([title, items]) => {
                    if (!items.length) return;
                    results.append(el('p', 'hs-heading', title), ...items.map(row));
                });
            if (!results.childElementCount) {
                results.append(el('div', 'hs-empty', 'No matches. Try another word or choose All categories.'));
            }
            results.hidden = false;
        };

        const search = () => {
            clearTimeout(timer);
            controller?.abort();
            const q = input.value.trim();
            if (q.length < 2) { results.hidden = true; return; }

            timer = setTimeout(async () => {
                controller = new AbortController();
                const params = new URLSearchParams({ q });
                if (!category.disabled) params.set('category', category.value);
                if (!sub.disabled) params.set('sub', sub.value);
                try {
                    const response = await fetch(`${form.dataset.suggest}?${params}`, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal,
                    });
                    if (!response.ok) throw new Error(response.status);
                    render(await response.json());
                } catch (error) {
                    if (error.name === 'AbortError') return;
                    results.replaceChildren(el('div', 'hs-empty', 'Suggestions did not load. Press Enter to search.'));
                    results.hidden = false;
                }
            }, 300);
        };

        toggle.addEventListener('click', () => { results.hidden = true; showMenu(menu.hidden); });

        menu.addEventListener('click', event => {
            const option = event.target.closest('.hs-option');
            if (!option) return;
            category.value = option.dataset.category || '';
            sub.value = option.dataset.sub || '';
            category.disabled = !category.value;
            sub.disabled = !sub.value;
            form.querySelector('.hs-label').textContent = option.dataset.label;
            showMenu(false);
            input.focus();
            search();
        });

        input.addEventListener('input', search);
        input.addEventListener('focus', () => { showMenu(false); search(); });

        form.addEventListener('keydown', event => {
            if (event.key === 'Escape') { showMenu(false); results.hidden = true; return; }
            if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;
            const panel = !menu.hidden ? menu : (!results.hidden ? results : null);
            if (!panel) return;
            event.preventDefault();
            const rows = [...panel.querySelectorAll('.hs-row')];
            if (!rows.length) return;
            const step = event.key === 'ArrowDown' ? 1 : -1;
            const current = rows.indexOf(document.activeElement);
            const next = current === -1 ? (step === 1 ? 0 : rows.length - 1) : (current + step + rows.length) % rows.length;
            rows[next].focus();
        });

        document.addEventListener('click', event => {
            if (!form.contains(event.target)) { showMenu(false); results.hidden = true; }
        });
    });
});
</script>
@endonce
BLADE;
}