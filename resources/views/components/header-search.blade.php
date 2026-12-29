<div class="main-menu-search">
    <form action="{{ route('search.index') }}" method="GET" class="header-search" autocomplete="off"
        data-suggest="{{ route('search.suggest') }}">
        <div class="navbar-search search-style-5">
            <div class="search-select">
                <div class="select-position">
                    <select name="scope" aria-label="Category">
                        <option value="">All</option>
                        @foreach ($categories as $category)
                            <optgroup label="{{ $category->name }}">
                                <option value="c-{{ $category->id }}" @selected(request('scope') === 'c-' . $category->id)>
                                    All {{ $category->name }}
                                </option>
                                @foreach ($category->subCategories as $sub)
                                    <option value="s-{{ $sub->id }}" @selected(request('scope') === 's-' . $sub->id)>
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="search-input">
                <input type="text" name="q" value="{{ request()->routeIs('search.index') ? request('q') : '' }}"
                    placeholder="Search" maxlength="100" aria-label="Search">
            </div>
            <div class="search-btn">
                <button type="submit" aria-label="Search"><i class="lni lni-search-alt"></i></button>
            </div>
        </div>

        <div class="search-suggest" hidden></div>
    </form>
</div>

@once
    <style>
        .header-search { position: relative; }
        .search-suggest { position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 999;
            max-height: 420px; overflow-y: auto; background: #fff; border: 1px solid #e6e6e6;
            border-radius: 6px; box-shadow: 0 12px 30px rgba(0, 0, 0, .12); text-align: left; }
        .search-suggest a { display: flex; align-items: center; gap: 12px; padding: 8px 12px; color: #081828; }
        .search-suggest a:hover, .search-suggest a:focus { background: #f4f7fa; }
        .search-suggest img, .search-suggest .no-image { width: 48px; height: 48px; flex: none; object-fit: contain; }
        .search-suggest strong { display: block; font-size: 14px; font-weight: 600; }
        .search-suggest small { color: #0167f3; }
        .search-suggest p { padding: 12px; margin: 0; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.header-search').forEach(function (form) {
                const input = form.querySelector('input[name="q"]');
                const select = form.querySelector('select[name="scope"]');
                const box = form.querySelector('.search-suggest');
                let timer, controller;

                function row(item) {
                    const link = document.createElement('a');
                    link.href = item.url;

                    const image = document.createElement(item.image ? 'img' : 'span');
                    if (item.image) {
                        image.src = item.image;
                        image.alt = '';
                    } else {
                        image.className = 'no-image';
                    }

                    const text = document.createElement('span');
                    const name = document.createElement('strong');
                    const label = document.createElement('small');
                    name.textContent = item.name;
                    label.textContent = item.label;
                    text.append(name, label);
                    link.append(image, text);

                    return link;
                }

                function search() {
                    clearTimeout(timer);
                    if (controller) controller.abort();

                    const q = input.value.trim();
                    if (q.length < 2) {
                        box.hidden = true;
                        return;
                    }

                    timer = setTimeout(function () {
                        controller = new AbortController();
                        const params = new URLSearchParams({ q: q, scope: select.value });

                        fetch(form.dataset.suggest + '?' + params, {
                            headers: { Accept: 'application/json' },
                            signal: controller.signal,
                        })
                            .then(response => response.ok ? response.json() : Promise.reject(response.status))
                            .then(function (data) {
                                const items = data.categories.concat(data.products);
                                box.replaceChildren(...items.map(row));

                                if (!items.length) {
                                    const empty = document.createElement('p');
                                    empty.textContent = 'No results found.';
                                    box.append(empty);
                                }
                                box.hidden = false;
                            })
                            .catch(function (error) {
                                if (error.name !== 'AbortError') box.hidden = true;
                            });
                    }, 300);
                }

                input.addEventListener('input', search);
                input.addEventListener('focus', search);
                select.addEventListener('change', search);

                document.addEventListener('click', function (event) {
                    if (!form.contains(event.target)) box.hidden = true;
                });
                form.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') box.hidden = true;
                });
            });
        });
    </script>
@endonce