<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Katalog NTN</title>
    <link rel="icon" type="image/png" href="{{ asset('src/gambar/favicon.png') }}">
    <link href="{{ asset('output.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #0f172a;
            color: #f1f5f9;
            margin: 0;
            padding: 32px 24px;
            min-height: 100vh;
        }
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .admin-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
        }
        .header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.18s ease;
            line-height: 1.2;
        }
        .btn-secondary-nav {
            background-color: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }
        .btn-secondary-nav:hover {
            background-color: #334155;
        }
        .btn-primary-add {
            background-color: #4a90e2;
            color: #0f172a;
        }
        .btn-primary-add:hover {
            background-color: #60a5fa;
        }
        .alert-success {
            background-color: rgba(16, 185, 129, 0.16);
            border: 1px solid #10b981;
            color: #6ee7b7;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
        }
        .table-card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 780px;
        }
        .admin-table thead tr {
            background-color: #162033;
            border-bottom: 1px solid #334155;
        }
        .admin-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
        }
        .admin-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #293548;
            font-size: 14px;
            vertical-align: middle;
        }
        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }
        .admin-table tbody tr:hover {
            background-color: rgba(51, 65, 85, 0.35);
        }
        .thumb-box {
            width: 64px;
            height: 64px;
            background-color: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .badge-kategori {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background-color: rgba(74, 144, 226, 0.16);
            color: #7dd3fc;
            border: 1px solid rgba(74, 144, 226, 0.35);
        }
        .action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn-sm {
            padding: 7px 14px;
            font-size: 13px;
            border-radius: 7px;
        }
        .btn-edit {
            background-color: rgba(245, 158, 11, 0.16);
            color: #fcd34d;
            border-color: rgba(245, 158, 11, 0.45);
        }
        .btn-edit:hover {
            background-color: rgba(245, 158, 11, 0.28);
        }
        .btn-delete {
            background-color: rgba(239, 68, 68, 0.16);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.45);
        }
        .btn-delete:hover {
            background-color: rgba(239, 68, 68, 0.28);
        }
    </style>
</head>
<body class="font-primary antialiased">
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; color: #4a90e2; font-weight: 800;">
                    Panel Admin
                </span>
                <h1 style="font-size: 28px; font-weight: 800; color: #ffffff; margin: 4px 0 0;">
                    Kelola Katalog Produk
                </h1>
            </div>
            <div class="header-actions">
                <a href="{{ route('products') }}" class="btn btn-secondary-nav">
                    Lihat Katalog Web
                </a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary-add">
                    + Tambah Produk
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Path Storage</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $imgUrl = $product->gambar
                                ? (str_starts_with($product->gambar, 'products/') ? asset('storage/' . $product->gambar) : asset($product->gambar))
                                : asset('src/gambar/logo.png');
                        @endphp
                        <tr>
                            <td>
                                <div class="thumb-box">
                                    <img src="{{ $imgUrl }}" alt="{{ $product->nama }}">
                                </div>
                            </td>
                            <td style="font-weight: 700; color: #ffffff;">{{ $product->nama }}</td>
                            <td><span class="badge-kategori">{{ $product->kategori }}</span></td>
                            <td style="color: #60a5fa; font-weight: 700; white-space: nowrap;">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td>{{ $product->stok }}</td>
                            <td style="font-size: 12px; color: #94a3b8; font-family: monospace;">
                                {{ $product->gambar }}
                            </td>
                            <td style="text-align: right;">
                                <div class="action-group">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-edit">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus produk dan file gambarnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 36px; text-align: center; color: #94a3b8;">
                                Belum ada produk di katalog. Klik <strong>+ Tambah Produk</strong> untuk mulai mengunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
