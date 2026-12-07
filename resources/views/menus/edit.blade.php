<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - {{ $app->getAppName() }}</title>
    <link rel="stylesheet" href="{{ asset('src/css/style.css') }}">
    <style>
        .form-card {
            max-width: 640px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            box-sizing: border-box;
        }
        .btn-submit {
            background: #2563eb;
            color: #ffffff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-cancel {
            margin-left: 10px;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
        }
        .error-box {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
    </style>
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
                <li><a href="{{ route('menus.index') }}" class="active">Kelola Menu</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">
        <div class="form-card">
            <h2 style="margin-top:0;">Edit Menu: {{ $menu->getTitle() }}</h2>

            @if ($errors->any())
                <div class="error-box">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('menus.update', $menu) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title">Nama Menu</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $menu->title) }}" required>
                </div>
                <div class="form-group">
                    <label for="stand">Nama Stand</label>
                    <input type="text" id="stand" name="stand" value="{{ old('stand', $menu->stand) }}" required>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <select id="category" name="category" required>
                        <option value="makanan-berat" @selected(old('category', $menu->category) === 'makanan-berat')>Makanan Berat</option>
                        <option value="camilan" @selected(old('category', $menu->category) === 'camilan')>Camilan</option>
                        <option value="minuman" @selected(old('category', $menu->category) === 'minuman')>Minuman</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price_num">Harga (Rp)</label>
                    <input type="number" id="price_num" name="price_num" value="{{ old('price_num', $menu->price_num) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stok</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $menu->stock) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label for="img">Gambar Menu</label>
                    <select id="img" name="img">
                        <option value="Assets/images/nasiGoreng.jpg" @selected(old('img', $menu->img) === 'Assets/images/nasiGoreng.jpg')>Nasi Goreng</option>
                        <option value="Assets/images/nasiKuning.jpg" @selected(old('img', $menu->img) === 'Assets/images/nasiKuning.jpg')>Nasi Kuning / Mie</option>
                        <option value="Assets/images/nasiAyamKatsu.jpg" @selected(old('img', $menu->img) === 'Assets/images/nasiAyamKatsu.jpg')>Ayam Katsu / Geprek</option>
                        <option value="Assets/images/EstehManis.jpg" @selected(old('img', $menu->img) === 'Assets/images/EstehManis.jpg')>Minuman Segar</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display:flex; align-items:center; gap:8px;">
                        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $menu->is_available)) style="width:auto;">
                        Menu Tersedia
                    </label>
                </div>

                <button type="submit" class="btn-submit">Update</button>
                <a href="{{ route('menus.index') }}" class="btn-cancel">Batal</a>
            </form>
        </div>
    </main>

    <footer><p>&copy; 2026 {{ $app->getAppName() }} Systems. Solusi Efisien Pre-Order {{ $app->getCanteenLocation() }}.</p></footer>
</body>
</html>
