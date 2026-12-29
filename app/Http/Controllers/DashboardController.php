<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $since = now()->subDays(30);

        $cards = collect([
            ['NEW CLIENT',   'icon-screen-desktop', 'primary', Customer::class, true],
            ['NEW PRODUCTS', 'icon-note',           'cyan',    Product::class,  true],
            ['NEW INVOICES', 'icon-doc',            'purple',  Order::class,    true],
            ['ALL PRODUCTS', 'icon-bag',            'success', Product::class,  false],
        ])->map(function ($card) use ($since) {
            [$title, $icon, $color, $model, $onlyNew] = $card;

            $total = $model::count();
            $count = $onlyNew ? $model::where('created_at', '>=', $since)->count() : $total;
            $percent = $total ? round($count / $total * 100) : 0;

            return compact('title', 'icon', 'color', 'count', 'percent');
        });

        return view('admin.home.index', compact('cards'));
    }
}