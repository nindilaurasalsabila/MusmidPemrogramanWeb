<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $app->getAppName() }} - {{ $app->getTagline() }}</title>
    <link rel="stylesheet" href="{{ asset('src/css/style.css') }}">
</head>
<body>

    <header>
        <div class="brand-container">
            <div class="brand-logo">TE</div>
            <div class="brand-name">
                <h1>{{ $app->getAppName() }}</h1>
                <span>{{ $app->getTagline() }}</span>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}" class="active">Beranda</a></li>
                <li><a href="{{ route('menus.index') }}">Kelola Menu</a></li>
                <li><a href="{{ asset('src/html/keranjang.html') }}" id="cart-link">Keranjang (0)</a></li>
                <li><a href="{{ asset('src/html/status.html') }}">Pesanan Saya</a></li>
                <li><a href="{{ asset('src/html/profile.html') }}">Profil Saya</a></li>
                <li><a href="{{ asset('src/html/login.html') }}" class="btn-auth-nav">Masuk / Portal</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">

        <section class="hero-banner">
            <div class="hero-content">
                <h2>Pre-Order Makanan Kantin Tanpa Antre</h2>
                <p>Pesan menu favorit dari berbagai stand kantin kampus secara digital. Ambil tepat waktu dan nikmati efisiensi tanpa batas.</p>
            </div>
        </section>

        <section class="search-section">
            <div class="search-input-wrap">
                <input type="text" id="search-input" placeholder="Cari Mie Ayam, Nasi Goreng, Jus...">
            </div>
            <div class="filter-select-wrap">
                <select id="category-select">
                    <option value="">Semua Kategori</option>
                    <option value="makanan-berat">Makanan Berat</option>
                    <option value="camilan">Camilan</option>
                    <option value="minuman">Minuman</option>
                </select>
            </div>
        </section>

        <section>
            <div class="catalog-header">
                <h3>Katalog Menu Kantin ({{ $app->getCanteenLocation() }})</h3>
            </div>

            <div class="menu-grid" id="menu-container">
                @foreach ($menuItems as $item)
                    <article class="food-card" data-name="{{ strtolower($item->getTitle()) }}" data-category="{{ $item->getCategory() }}">
                        <div class="food-image">
                            <img src="{{ asset($item->getImg()) }}" alt="{{ $item->getTitle() }}">
                            <span class="food-badge">{{ $item->getCategoryLabel() }}</span>
                        </div>
                        <div class="food-details">
                            <h4>{{ $item->getTitle() }}</h4>
                            <div class="stand-name">{{ $item->getStand() }}</div>
                            <div class="food-pricing">
                                <span class="price">{{ $item->getFormattedPrice() }}</span>
                                @if ($item->getStockStatus() === 'out')
                                    <span class="stock" style="background:#fee2e2; color:#dc2626;">Stok Habis</span>
                                @elseif ($item->getStockStatus() === 'low')
                                    <span class="stock" style="background:#fef3c7; color:#d97706;">Stok Menipis ({{ $item->getStock() }})</span>
                                @else
                                    <span class="stock">Stok: {{ $item->getStock() }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="food-actions">
                            <a href="{{ route('menu.show', $item->getKeyValue()) }}" class="btn-detail">Detail</a>
                            <button
                                type="button"
                                class="btn-cart"
                                onclick="addToCart('{{ $item->getKeyValue() }}')"
                                @if (!$item->isAvailable()) disabled style="opacity:0.55; cursor:not-allowed;" @endif
                            >
                                {{ $item->isAvailable() ? '+ Keranjang' : 'Stok Habis' }}
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="empty-message" style="display:none; text-align:center; padding:30px;">
                <p>🍽️ Maaf, menu makanan yang Anda cari tidak ditemukan.</p>
            </div>
        </section>
    </main>

    <div id="toast-notification">✓ Menu berhasil ditambahkan ke keranjang!</div>
    <footer><p>&copy; 2026 {{ $app->getAppName() }} Systems. Solusi Efisien Pre-Order {{ $app->getCanteenLocation() }}.</p></footer>

    <script>
        window.serverMenuDatabase = @json($menuDatabase);
    </script>
    <script src="{{ asset('src/js/main.js') }}"></script>
</body>
</html>
