<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless($product->status == 1, 404);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:255', Rule::unique('reviews')->where('product_id', $product->id)],
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ], [
            'email.unique' => 'You have already reviewed this product.',
        ]);

        $product->reviews()->create($data);

        return back()->with('review_message', 'Thank you for your review.');
    }
}