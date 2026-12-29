<form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-cart-form">
    @csrf
    <input type="hidden" name="qty" value="1">
    <button type="submit" class="btn"><i class="lni lni-cart"></i> Add to Cart</button>
</form>

@once
    <style>
        .add-cart-form { display: inline-block; margin: 0; }
        .product-actions { display: flex; justify-content: center; align-items: center; gap: 6px; }
        .single-product .product-image .button.product-actions { width: 100%; padding: 0 6px; }
        .product-actions .btn { width: auto; padding: 10px; font-size: 12px; white-space: nowrap; }
        .single-list .add-cart-form .btn { padding: 5px 10px; font-size: 12px; margin-top: 6px; }
        /* Show only on mouse over (touch screens have no hover, so they stay visible) */
        @media (hover: hover) {
            .single-banner .add-cart-form,
            .single-list .add-cart-form,
            .offer-content .product-actions { opacity: 0; transition: opacity .3s; }

            .single-banner:hover .add-cart-form,
            .single-banner:focus-within .add-cart-form,
            .single-list:hover .add-cart-form,
            .single-list:focus-within .add-cart-form,
            .offer-content:hover .product-actions,
            .offer-content:focus-within .product-actions { opacity: 1; }
        }
    </style>
@endonce