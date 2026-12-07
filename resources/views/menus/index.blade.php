<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - {{ $app->getAppName() }}</title>
    <link rel="stylesheet" href="{{ asset('src/css/style.css') }}">
    <style>
        .crud-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .btn-primary-crud {
            background: #dc2626;
            color: #ffffff;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            border: none;
            cursor: pointer;
        }
        .btn-primary-crud:hover { background: #b91c1c; }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .crud-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }
        .crud-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.92rem;
        }
        .crud-table th {
            background: #f8fafc;
            padding: 12px 14px;
            border-bottom: 2px solid #e2e8f0;
            color: #64748b;
            font-size: 0.82rem;
            text-transform: uppercase;
        }
        .crud-table td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        .action-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .btn-edit {
            background: #2563eb;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 600;
        }
        .btn-delete {
            background: #dc2626;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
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
                <li><a href="{{ asset('src/html/keranjang.html') }}" id="cart-link">Keranjang (0)</a></li>
                <li><a href="{{ asset('src/html/status.html') }}">Pesanan Saya</a></li>
                <li><a href="{{ asset('src/html/profile.html') }}">Profil Saya</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">
        <div class="crud-header">
            <div>
                <h2 style="margin:0;">Manajemen Menu Kantin (Database CRUD)</h2>
                <p style="margin:4px 0 0 0; color:#64748b;">Data dikelola langsung melalui Laravel Eloquent ORM &amp; Database.</p>
            </div>
            <a href="{{ route('menus.create') }}" class="btn-primary-crud">+ Tambah Menu</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="crud-card">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Stand</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menuItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><img src="{{ $item->getImageUrl() }}" alt="{{ $item->getTitle() }}" style="width:56px; height:42px; object-fit:cover; border-radius:6px;"></td>
                            <td style="font-weight:600;">{{ $item->getTitle() }}</td>
                            <td>{{ $item->getStand() }}</td>
                            <td>{{ $item->getCategoryLabel() }}</td>
                            <td>{{ $item->getFormattedPrice() }}</td>
                            <td>
                                @if ($item->getStockStatus() === 'out')
                                    <span class="stock" style="background:#fee2e2; color:#dc2626;">Habis ({{ $item->getStock() }})</span>
                                @elseif ($item->getStockStatus() === 'low')
                                    <span class="stock" style="background:#fef3c7; color:#d97706;">Menipis ({{ $item->getStock() }})</span>
                                @else
                                    <span class="stock">{{ $item->getStock() }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('menus.edit', $item) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('menus.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center; padding:24px; color:#64748b;">Belum ada data menu di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <footer><p>&copy; 2026 {{ $app->getAppName() }} Systems. Solusi Efisien Pre-Order {{ $app->getCanteenLocation() }}.</p></footer>
    <script src="{{ asset('src/js/main.js') }}"></script>
</body>
</html>
