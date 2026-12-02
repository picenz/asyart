
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - ASYART.MERCH</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-gray-900 font-sans relative overflow-x-hidden">

    <!-- SEARCH BACKDROP -->
    <div id="search-backdrop" onclick="closeSearchOverlay()"
        class="fixed inset-0 bg-black/40 z-40 hidden transition-opacity"></div>

    <!-- NAVBAR & SEARCH -->
    <div class="sticky top-0 z-50 bg-white border-b border-gray-200">
        <nav class="px-4 md:px-12 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">

                <a href="{{ route('home') }}"
                    class="text-xl font-bold tracking-wider font-serif hover:opacity-80 transition">
                    ASYART.MERCH
                </a>

                <!-- DESKTOP SEARCH -->
                <div class="hidden md:block w-[450px] relative">
                    <form action="{{ route('search') }}" method="GET"
                        onsubmit="handleSearchSubmit(this)" class="relative flex items-center">

                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>

                        <input type="text" id="search-input" name="q"
                            value="{{ $query ?? '' }}"
                            placeholder="Search products" autocomplete="off"
                            oninput="handleSearchInput()"
                            class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-8 py-2 text-sm focus:outline-none focus:border-black transition">

                        <button type="button" id="clear-search-btn"
                            onclick="clearSearchInput()"
                            class="absolute inset-y-0 right-3 hidden items-center text-gray-400 hover:text-black text-sm font-bold">
                            ×
                        </button>
                    </form>
                </div>

                <!-- CART & HOME -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('cart.page') }}"
                        class="relative hover:opacity-75 transition duration-150 mr-2">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>

                        <span id="cart-count-desktop"
                            class="absolute -top-1 -right-2 text-[10px] bg-black text-white rounded-full w-4 h-4 flex items-center justify-center font-medium">
                            {{ auth()->check() && auth()->user()->role === 'customer' ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0 }}
                        </span>
                    </a>

                    <a href="{{ route('home') }}"
                        class="text-xs font-medium border border-black px-3 py-1.5 rounded hover:bg-black hover:text-white transition">
                        Home
                    </a>
                </div>

                <!-- MOBILE CART -->
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('cart.page') }}" class="relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>

                        <span id="cart-count-mobile"
                            class="absolute -top-1 -right-2 text-[10px] bg-black text-white rounded-full w-4 h-4 flex items-center justify-center font-medium">
                            {{ auth()->check() && auth()->user()->role === 'customer' ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0 }}
                        </span>
                    </a>

                    <a href="{{ route('home') }}"
                        class="text-xs font-medium border border-black px-3 py-1.5 rounded">
                        Home
                    </a>
                </div>
            </div>
        </nav>

        <!-- MOBILE SEARCH -->
        <div class="px-4 py-2 md:hidden bg-white border-t border-gray-100">
            <form action="{{ route('search') }}" method="GET"
                onsubmit="handleSearchSubmit(this)" class="w-full relative">

                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>

                    <input type="text" id="search-input-mobile" name="q"
                        value="{{ $query ?? '' }}"
                        placeholder="Search products" autocomplete="off"
                        oninput="handleSearchInput()"
                        class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-8 py-2 text-sm focus:outline-none focus:border-black transition">

                    <button type="button" id="clear-search-btn-mobile"
                        onclick="clearSearchInput()"
                        class="absolute inset-y-0 right-3 hidden items-center text-gray-400 hover:text-black text-sm font-bold">
                        ×
                    </button>
                </div>
            </form>
        </div>

        <!-- SEARCH OVERLAY -->
        <div id="search-overlay-box"
            class="absolute top-full left-4 right-4 md:left-1/2 md:-translate-x-1/2 md:w-[700px] mt-2 bg-white border border-gray-200 shadow-2xl rounded-lg p-4 md:p-5 z-50 hidden max-h-[380px] overflow-y-auto">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 text-xs text-gray-800">

                <!-- SUGGESTIONS -->
                <div class="space-y-2 md:space-y-3">
                    <h4 class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                        Suggestions
                    </h4>
                    <ul id="suggestions-list" class="space-y-1.5 md:space-y-2"></ul>
                </div>

                <!-- RECENT & POPULAR -->
                <div class="space-y-3 md:space-y-5">
                    <div>
                        <div class="flex items-center justify-between mb-1.5 md:mb-2">
                            <h4 class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                                Recent Searches
                            </h4>

                            <button type="button" onclick="clearAllRecentSearches()"
                                class="text-[10px] text-gray-400 hover:text-black underline">
                                Clear
                            </button>
                        </div>

                        <ul id="recent-searches-list" class="space-y-1 md:space-y-1.5"></ul>
                    </div>

                    <div>
                        <h4 class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5 md:mb-2">
                            Popular
                        </h4>

                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" onclick="applySearchTag('Long Sleeve')"
                                class="border border-gray-200 px-2 py-1 rounded text-gray-700 hover:border-black transition">
                                Long Sleeve
                            </button>

                            <button type="button" onclick="applySearchTag('Short Sleeve')"
                                class="border border-gray-200 px-2 py-1 rounded text-gray-700 hover:border-black transition">
                                Short Sleeve
                            </button>

                            <button type="button" onclick="applySearchTag('Baby Tee')"
                                class="border border-gray-200 px-2 py-1 rounded text-gray-700 hover:border-black transition">
                                Baby Tee
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT PREVIEW -->
                <div class="space-y-2 md:space-y-3">
                    <div class="flex items-center justify-between">
                        <h4 class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                            Products
                        </h4>

                        <a href="javascript:void(0)" onclick="viewAllResults()"
                            class="text-[10px] text-black font-semibold underline">
                            View all <span id="search-result-count">0</span> results
                        </a>
                    </div>

                    <div id="search-products-preview"
                        class="space-y-2 max-h-36 md:max-h-48 overflow-y-auto"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- DATA PRODUK DARI BACKEND -->
    <div id="katalog-grid" class="hidden">

        @foreach (($results ?? []) as $item)
            <div class="produk-item"
                data-nama="{{ $item['nama'] }}"
                data-kategori="{{ $item['kategori'] ?? '' }}"
                data-harga="{{ preg_replace('/[^0-9]/', '', $item['harga'] ?? '0') }}"
                data-gambar="{{ asset('images/' . ($item['gambar_hitam'] ?? '')) }}"
                data-url="{{ route('product.show', $item['id']) }}">
            </div>
        @endforeach

        @foreach (($recommendations ?? []) as $item)
            <div class="produk-item"
                data-nama="{{ $item['nama'] }}"
                data-kategori="{{ $item['kategori'] ?? '' }}"
                data-harga="{{ preg_replace('/[^0-9]/', '', $item['harga'] ?? '0') }}"
                data-gambar="{{ asset('images/' . ($item['gambar_hitam'] ?? '')) }}"
                data-url="{{ route('product.show', $item['id']) }}">
            </div>
        @endforeach

    </div>

    <!-- SEARCH RESULTS -->
    <main class="max-w-7xl mx-auto px-4 md:px-12 py-8 space-y-8">

        <div class="space-y-4">

            <div>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-black border border-gray-200 hover:border-black px-3 py-1.5 rounded-md transition active:scale-95">

                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>

                    Kembali ke Katalog
                </a>
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-serif font-medium mb-2">
                    Search Results for "{{ $query ?? '' }}"
                </h1>

                <p class="text-xs text-gray-500">
                    Menampilkan {{ count($results ?? []) }} produk yang sesuai.
                </p>
            </div>
        </div>

        @if (!empty($results) && count($results) > 0)

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">

                @foreach ($results as $item)
                    <div class="group space-y-2">

                        <a href="{{ route('product.show', $item['id']) }}"
                            class="aspect-square bg-gray-100 rounded-md overflow-hidden border border-gray-200 block">

                            <img src="{{ asset('images/' . $item['gambar_hitam']) }}"
                                alt="{{ $item['nama'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>

                        <div>
                            <a href="{{ route('product.show', $item['id']) }}" class="block">
                                <h4 class="text-xs font-medium text-gray-900 group-hover:underline">
                                    {{ $item['nama'] }}
                                </h4>
                            </a>

                            <p class="text-[10px] text-gray-400">
                                {{ $item['kategori'] }}
                            </p>

                            <p class="text-xs font-semibold text-gray-900 mt-0.5">
                                {{ $item['harga'] }}
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>

        @else

            <!-- NO RESULTS -->
            <div class="text-center py-12 space-y-4 border border-dashed border-gray-200 rounded-xl bg-gray-50/50">

                <p class="text-sm font-medium text-gray-800">
                    Waduh, produk yang lu cari gak ketemu cuy.
                </p>

                <p class="text-xs text-gray-400">
                    Coba kata kunci lain atau cek rekomendasi produk di bawah ini.
                </p>

                <a href="{{ route('home') }}"
                    class="inline-block border border-black bg-black text-white px-6 py-2.5 rounded text-xs font-medium hover:bg-gray-800 transition">
                    Kembali ke Katalog
                </a>
            </div>

        @endif

        <!-- RECOMMENDATIONS -->
        @if (!empty($recommendations) && count($recommendations) > 0)

            <div class="border-t border-gray-200 pt-12 space-y-6">

                <h2 class="text-xl md:text-2xl font-serif font-medium">
                    {{ !empty($hasSimilar) ? 'Mungkin maksud kamu?' : 'You might like' }}
                </h2>

                @if (!empty($hasSimilar))
                    <p class="text-xs text-gray-500">
                        Kami menemukan beberapa produk dengan nama yang mirip dengan "{{ $query }}".
                    </p>
                @else
                    <p class="text-xs text-gray-500">
                        Coba cek beberapa rekomendasi produk berikut.
                    </p>
                @endif

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">

                    @foreach ($recommendations as $item)
                        <div class="group space-y-2">

                            <a href="{{ route('product.show', $item['id']) }}"
                                class="aspect-square bg-gray-100 rounded-md overflow-hidden border border-gray-200 block">

                                <img src="{{ asset('images/' . $item['gambar_hitam']) }}"
                                    alt="{{ $item['nama'] }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </a>

                            <div>
                                <a href="{{ route('product.show', $item['id']) }}">
                                    <h4 class="text-xs font-medium text-gray-900 group-hover:underline">
                                        {{ $item['nama'] }}
                                    </h4>
                                </a>

                                <p class="text-[10px] text-gray-400">
                                    {{ $item['kategori'] }}
                                </p>

                                <p class="text-xs font-semibold text-gray-900 mt-0.5">
                                    {{ $item['harga'] }}
                                </p>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>

        @endif

    </main>

    <!-- SEARCH JAVASCRIPT -->
    <script>
        const RECENT_STORAGE_KEY = 'asyart_recent_searches';
        const SEARCH_URL = @json(route('search'));

        let recentSearches = [];
        let scrollPosition = 0;

        // ---------- RECENT SEARCHES ----------

        function loadRecentSearches() {
            try {
                const saved = JSON.parse(localStorage.getItem(RECENT_STORAGE_KEY));

                return Array.isArray(saved)
                    ? saved.filter(item => typeof item === 'string')
                    : [];
            } catch (error) {
                return [];
            }
        }

        function saveRecentSearch(term) {
            const clean = String(term || '').trim();

            if (!clean) return;

            recentSearches = recentSearches.filter(
                item => item.toLowerCase() !== clean.toLowerCase()
            );

            recentSearches.unshift(clean);
            recentSearches = recentSearches.slice(0, 5);

            localStorage.setItem(
                RECENT_STORAGE_KEY,
                JSON.stringify(recentSearches)
            );

            renderRecentSearches();
        }

        function handleSearchSubmit(formEl) {
            const input = formEl.querySelector('input[name="q"]');
            const query = input ? input.value.trim() : '';

            if (query) {
                saveRecentSearch(query);
            }
        }

        function removeRecentSearch(index) {
            recentSearches.splice(index, 1);

            localStorage.setItem(
                RECENT_STORAGE_KEY,
                JSON.stringify(recentSearches)
            );

            renderRecentSearches();
        }

        function clearAllRecentSearches() {
            recentSearches = [];

            localStorage.setItem(
                RECENT_STORAGE_KEY,
                JSON.stringify(recentSearches)
            );

            renderRecentSearches();
        }

        function renderRecentSearches() {
            const container = document.getElementById('recent-searches-list');

            if (!container) return;

            if (recentSearches.length === 0) {
                container.innerHTML =
                    '<li class="text-gray-400 text-[11px]">No recent searches</li>';
                return;
            }

            container.innerHTML = recentSearches.map((item, index) => `
                <li class="flex items-center justify-between text-gray-600 hover:text-black group">
                    <span onclick="applySearchTag(decodeURIComponent('${encodeURIComponent(item)}'))"
                        class="cursor-pointer flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-black"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        ${escapeHtml(item)}
                    </span>

                    <button type="button" onclick="removeRecentSearch(${index})"
                        class="text-gray-300 hover:text-black text-xs font-bold">
                        ×
                    </button>
                </li>
            `).join('');
        }

        // ---------- SEARCH INPUT ----------

        function getSearchValue() {
            const desktop = document.getElementById('search-input');
            const mobile = document.getElementById('search-input-mobile');

            if (document.activeElement === mobile) return mobile.value;
            if (document.activeElement === desktop) return desktop.value;

            return (desktop && desktop.value.trim() !== '')
                ? desktop.value
                : (mobile ? mobile.value : '');
        }

        function handleSearchInput() {
            const desktop = document.getElementById('search-input');
            const mobile = document.getElementById('search-input-mobile');

            const query = getSearchValue();

            if (desktop && mobile) {
                if (document.activeElement === mobile) {
                    desktop.value = mobile.value;
                }

                if (document.activeElement === desktop) {
                    mobile.value = desktop.value;
                }
            }

            updateClearButtons();
            renderSuggestions(query);
        }

        function updateClearButtons() {
            const desktop = document.getElementById('search-input');
            const mobile = document.getElementById('search-input-mobile');

            const desktopButton = document.getElementById('clear-search-btn');
            const mobileButton = document.getElementById('clear-search-btn-mobile');

            if (desktopButton) {
                desktopButton.style.display =
                    desktop && desktop.value.trim() ? 'flex' : 'none';
            }

            if (mobileButton) {
                mobileButton.style.display =
                    mobile && mobile.value.trim() ? 'flex' : 'none';
            }
        }

        function clearSearchInput() {
            const desktop = document.getElementById('search-input');
            const mobile = document.getElementById('search-input-mobile');

            if (desktop) desktop.value = '';
            if (mobile) mobile.value = '';

            updateClearButtons();
            renderSuggestions('');

            const activeInput = window.innerWidth < 768 ? mobile : desktop;

            if (activeInput) {
                activeInput.focus();
            }
        }

        // ---------- SEARCH OVERLAY ----------

        function lockScroll() {
            if (document.body.style.position === 'fixed') return;

            scrollPosition = window.pageYOffset;

            document.body.style.overflow = 'hidden';
            document.body.style.position = 'fixed';
            document.body.style.top = `-${scrollPosition}px`;
            document.body.style.width = '100%';
        }

        function unlockScroll() {
            if (document.body.style.position !== 'fixed') return;

            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('position');
            document.body.style.removeProperty('top');
            document.body.style.removeProperty('width');

            window.scrollTo(0, scrollPosition);
        }

        function openSearchOverlay() {
            const overlay = document.getElementById('search-overlay-box');
            const backdrop = document.getElementById('search-backdrop');

            if (!overlay || !backdrop) return;

            overlay.classList.remove('hidden');
            backdrop.classList.remove('hidden');

            recentSearches = loadRecentSearches();

            renderRecentSearches();
            renderSuggestions(getSearchValue());

            lockScroll();
        }

        function closeSearchOverlay() {
            document.getElementById('search-overlay-box')?.classList.add('hidden');
            document.getElementById('search-backdrop')?.classList.add('hidden');

            unlockScroll();
        }

        // ---------- SUGGESTIONS & PRODUCT PREVIEW ----------

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character]));
        }

        function suggestionItem(value) {
            return `
                <li onclick="applySearchTag(decodeURIComponent('${encodeURIComponent(value)}'))"
                    class="cursor-pointer text-gray-600 hover:text-black flex items-center justify-between">
                    <span>🔍 ${escapeHtml(value)}</span>
                    <span class="text-gray-400">↗</span>
                </li>
            `;
        }

        function renderSuggestions(query) {
            const suggestionContainer = document.getElementById('suggestions-list');
            const previewContainer = document.getElementById('search-products-preview');
            const resultCount = document.getElementById('search-result-count');

            if (!suggestionContainer || !previewContainer) return;

            const q = String(query || '').toLowerCase().trim();

            const products = Array.from(
                document.querySelectorAll('#katalog-grid .produk-item')
            );

            const matches = products.filter(item => {
                const name = (item.dataset.nama || '').toLowerCase();
                const category = (item.dataset.kategori || '').toLowerCase();

                return !q || name.includes(q) || category.includes(q);
            });

            if (!q) {
                suggestionContainer.innerHTML = [
                    'Long Sleeve',
                    'Baby Tee',
                    'Short Sleeve'
                ].map(suggestionItem).join('');
            } else {
                suggestionContainer.innerHTML = matches
                    .slice(0, 4)
                    .map(item => suggestionItem(item.dataset.nama))
                    .join('') || '<li class="text-gray-400">No suggestions found</li>';
            }

            if (resultCount) {
                resultCount.textContent = matches.length;
            }

            previewContainer.innerHTML = matches.slice(0, 3).map(item => `
                <a href="${escapeHtml(item.dataset.url)}"
                    class="flex items-center gap-3 p-1 rounded hover:bg-gray-50">

                    <img src="${escapeHtml(item.dataset.gambar)}"
                        class="w-10 h-10 object-cover rounded bg-gray-100"
                        alt="${escapeHtml(item.dataset.nama)}">

                    <div>
                        <h5 class="text-xs font-medium text-gray-900 leading-tight">
                            ${escapeHtml(item.dataset.nama)}
                        </h5>

                        <p class="text-[10px] text-gray-400">
                            ${escapeHtml(item.dataset.kategori)}
                        </p>

                        <p class="text-[11px] font-semibold text-gray-800">
                            Rp${Number(item.dataset.harga || 0).toLocaleString('id-ID')}
                        </p>
                    </div>
                </a>
            `).join('') || '<p class="text-gray-400 text-xs">No matching products</p>';
        }

        // ---------- SEARCH ACTIONS ----------

        function applySearchTag(tagText) {
            const desktop = document.getElementById('search-input');
            const mobile = document.getElementById('search-input-mobile');

            if (desktop) desktop.value = tagText;
            if (mobile) mobile.value = tagText;

            saveRecentSearch(tagText);

            window.location.href =
                SEARCH_URL + '?q=' + encodeURIComponent(tagText);
        }

        function viewAllResults() {
            const query = getSearchValue().trim();

            if (query) {
                saveRecentSearch(query);
            }

            window.location.href =
                SEARCH_URL + '?q=' + encodeURIComponent(query);
        }

        // ---------- CART COUNT ----------

        async function updateCartCountUI() {
            try {
                const response = await fetch(@json(route('cart.count')), {
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) return;

                const data = await response.json();
                const count = Number(data.count) || 0;

                const desktop = document.getElementById('cart-count-desktop');
                const mobile = document.getElementById('cart-count-mobile');

                if (desktop) desktop.textContent = count;
                if (mobile) mobile.textContent = count;

            } catch (error) {
                console.error('Gagal mengambil jumlah keranjang:', error);
            }
        }

        // ---------- INITIALIZATION ----------

        document.addEventListener('DOMContentLoaded', () => {
            recentSearches = loadRecentSearches();

            renderRecentSearches();
            renderSuggestions(getSearchValue());
            updateClearButtons();
            updateCartCountUI();

            document.getElementById('search-input')
                ?.addEventListener('focus', openSearchOverlay);

            document.getElementById('search-input-mobile')
                ?.addEventListener('focus', openSearchOverlay);
        });
    </script>

</body>
</html>
