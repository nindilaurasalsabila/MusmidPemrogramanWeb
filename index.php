<?php require_once __DIR__ . '/src/php/data.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($app->getAppName(), ENT_QUOTES, 'UTF-8'); ?> - <?= htmlspecialchars($app->getTagline(), ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="src/css/style.css">
</head>
<body>

    <header>
        <div class="brand-container">
            <div class="brand-logo">TE</div>
            <div class="brand-name">
                <h1><?= htmlspecialchars($app->getAppName(), ENT_QUOTES, 'UTF-8'); ?></h1>
                <span><?= htmlspecialchars($app->getTagline(), ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="src/html/keranjang.html" id="cart-link">Keranjang (0)</a></li>
                <li><a href="src/html/status.html">Pesanan Saya</a></li>
                <li><a href="src/html/profile.html">Profil Saya</a></li>
                <li><a href="src/html/login.html" class="btn-auth-nav">Masuk / Portal</a></li>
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
                <h3>Katalog Menu Kantin (<?= htmlspecialchars($app->getCanteenLocation(), ENT_QUOTES, 'UTF-8'); ?>)</h3>
            </div>
            
            <!-- Render Data Menu Secara Dinamis Menggunakan Object PHP -->
            <div class="menu-grid" id="menu-container">
                <?php foreach ($menuItems as $item): ?>
                    <?= $item->renderCard() . "\n"; ?>
                <?php endforeach; ?>
            </div>

            <div id="empty-message" style="display:none; text-align:center; padding:30px;">
                <p>🍽️ Maaf, menu makanan yang Anda cari tidak ditemukan.</p>
            </div>
        </section>
    </main>

    <div id="toast-notification">✓ Menu berhasil ditambahkan ke keranjang!</div>
    <footer><p>&copy; 2026 <?= htmlspecialchars($app->getAppName(), ENT_QUOTES, 'UTF-8'); ?> Systems. Solusi Efisien Pre-Order <?= htmlspecialchars($app->getCanteenLocation(), ENT_QUOTES, 'UTF-8'); ?>.</p></footer>

    <!-- Data Menu dari PHP OOP untuk Keranjang & Script Interaktif -->
    <script>
        window.serverMenuDatabase = <?= json_encode($menuDatabase, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="src/js/main.js"></script>
</body>
</html>