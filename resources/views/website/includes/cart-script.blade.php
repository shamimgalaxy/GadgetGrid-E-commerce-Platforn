<style>
    .header-cart.is-open .shopping-item { opacity: 1; visibility: visible; transform: none; }

    /* Popup after "Add to Cart": stays on screen wherever the page is scrolled */
    .header-cart.is-toast .shopping-item {
        position: fixed !important;
        top: 20px !important;
        right: 15px !important;
        left: auto !important;
        width: 300px;
        max-width: calc(100vw - 30px);
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        z-index: 99999 !important;
    }

    .cart-added-note { color: #198754; font-weight: 700; font-size: 14px; margin-bottom: 10px; }
</style>

<script>
document.addEventListener('submit', async function (e) {
    const form = e.target;
    if (e.defaultPrevented || !form.action.includes('/cart/add/')) return;
    e.preventDefault();

    if (form.dataset.busy) return;
    form.dataset.busy = '1';

    const parse = html => new DOMParser().parseFromString(html, 'text/html');

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form, e.submitter),
            headers: { 'Accept': 'application/json' },
        });

        if (res.status === 422) {
            alert((await res.json()).message);
            return;
        }
        if (!res.ok) throw new Error(res.status);

        // "Buy now" style buttons that send the customer to checkout
        if (res.redirected && new URL(res.url).pathname.startsWith('/checkout')) {
            location.href = res.url;
            return;
        }

        let page = parse(await res.text());
        if (!page.querySelector('.header-cart')) {
            page = parse(await (await fetch(location.href)).text());
        }

        const fresh = page.querySelector('.header-cart');
        if (!fresh) throw new Error('Header cart not found');

        document.querySelectorAll('.header-cart').forEach(cart => {
            ['.total-items', '.header-cart-amount', '.shopping-item'].forEach(part => {
                const target = cart.querySelector(part);
                const source = fresh.querySelector(part);
                if (target && source) target.innerHTML = source.innerHTML;
            });

            cart.querySelector('.shopping-item')
                ?.insertAdjacentHTML('afterbegin', '<div class="cart-added-note">✓ Product added to cart</div>');

            clearTimeout(cart.closeTimer);
            clearTimeout(cart.resetTimer);
            cart.classList.add('is-toast', 'is-open');

            cart.closeTimer = setTimeout(() => {
                cart.classList.remove('is-open');
                // wait for the fade out, then return the box to the header
                cart.resetTimer = setTimeout(() => {
                    cart.classList.remove('is-toast');
                    cart.querySelector('.cart-added-note')?.remove();
                }, 300);
            }, 3000);
        });
    } catch (error) {
        location.reload();
    } finally {
        delete form.dataset.busy;
    }
});
</script>