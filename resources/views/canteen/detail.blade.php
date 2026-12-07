<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->getTitle() }} - {{ $app->getAppName() }}</title>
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
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('menus.index') }}">Kelola Menu</a></li>
                <li><a href="{{ asset('src/html/keranjang.html') }}" id="cart-link">Keranjang (0)</a></li>
                <li><a href="{{ asset('src/html/status.html') }}">Pesanan Saya</a></li>
                <li><a href="{{ asset('src/html/profile.html') }}">Profil Saya</a></li>
                <li><a href="{{ asset('src/html/login.html') }}" class="btn-auth-nav">Masuk / Portal</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">
        <p style="margin-bottom: 20px;">
            <a href="{{ route('home') }}" style="text-decoration:none; color:#64748b; font-weight:600;">&larr; Kembali ke Katalog Menu</a>
        </p>

        <article class="food-card" style="max-width: 720px; margin: 0 auto;">
            <div class="food-image" style="height: 300px;">
                <img src="{{ asset($item->getImg()) }}" alt="{{ $item->getTitle() }}">
                <span class="food-badge">{{ $item->getCategoryLabel() }}</span>
            </div>
            <div class="food-details">
                <h2 style="margin: 0 0 8px 0;">{{ $item->getTitle() }}</h2>
                <div class="stand-name" style="margin-bottom: 16px;">{{ $item->getStand() }} &bull; {{ $app->getCanteenLocation() }}</div>
                <div class="food-pricing">
                    <span class="price" style="font-size: 1.35rem;">{{ $item->getFormattedPrice() }}</span>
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
                <a href="{{ route('home') }}" class="btn-detail">Kembali</a>
                <button
                    type="button"
                    class="btn-cart"
                    onclick="addToCart('{{ $item->getKeyValue() }}')"
                    @if (!$item->isAvailable()) disabled style="opacity:0.55; cursor:not-allowed;" @endif
                >
                    {{ $item->isAvailable() ? '+ Tambah ke Keranjang' : 'Stok Habis' }}
                </button>
            </div>
        </article>
    </main>

    <div id="toast-notification">✓ Menu berhasil ditambahkan ke keranjang!</div>
    <footer><p>&copy; 2026 {{ $app->getAppName() }} Systems. Solusi Efisien Pre-Order {{ $app->getCanteenLocation() }}.</p></footer>

    <script>
        window.serverMenuDatabase = @json([$item->getKeyValue() => $item->toCartArray()]);
    </script>
    <script src="{{ asset('src/js/main.js') }}"></script>
</body>
</html>
