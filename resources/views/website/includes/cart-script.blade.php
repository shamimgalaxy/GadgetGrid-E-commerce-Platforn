<style>
    .header-cart.is-open .shopping-item { opacity: 1; visibility: visible; transform: none; }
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
                const target = cart.querySelector(part) || cart.parentElement.querySelector(part);
                const source = fresh.querySelector(part) || fresh.parentElement.querySelector(part);
                if (target && source) target.innerHTML = source.innerHTML;
            });

            cart.classList.add('is-open');
            clearTimeout(cart.closeTimer);
            cart.closeTimer = setTimeout(() => cart.classList.remove('is-open'), 3000);
        });
    } catch (error) {
        location.reload();
    } finally {
        delete form.dataset.busy;
    }
});
</script>