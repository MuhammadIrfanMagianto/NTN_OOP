<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin NTN</title>
    <link rel="icon" type="image/png" href="{{ asset('src/gambar/favicon.png') }}">
    <link href="{{ asset('output.css') }}" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background-color: #0f172a;
            color: #f1f5f9;
            margin: 0;
            padding: 36px 20px;
            min-height: 100vh;
        }
        .form-card {
            max-width: 620px;
            margin: 0 auto;
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.28);
        }
        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 560px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
            .form-card {
                padding: 22px 18px;
            }
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 7px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border-radius: 8px;
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #f8fafc;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s ease;
        }
        .form-control:focus {
            border-color: #4a90e2;
        }
        input[type="file"].form-control {
            padding: 8px 10px;
            color: #cbd5e1;
        }
        input[type="file"].form-control::file-selector-button {
            background-color: #334155;
            color: #f8fafc;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            margin-right: 12px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
        }
        input[type="file"].form-control::file-selector-button:hover {
            background-color: #475569;
        }
        .error-text {
            color: #f87171;
            font-size: 12px;
            font-weight: 600;
            margin: 6px 0 0;
        }
        .form-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            padding-top: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .btn-submit {
            background-color: #4a90e2;
            color: #0f172a;
        }
        .btn-submit:hover {
            background-color: #60a5fa;
        }
        .btn-cancel {
            background-color: #334155;
            color: #e2e8f0;
        }
        .btn-cancel:hover {
            background-color: #475569;
        }
    </style>
</head>
<body class="font-primary antialiased">
    <div class="form-card">
        <span style="font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; color: #4a90e2; font-weight: 800;">
            Panel Admin
        </span>
        <h1 style="font-size: 24px; font-weight: 800; color: #ffffff; margin: 4px 0 22px;">
            Tambah Produk & Upload Gambar
        </h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" novalidate class="form-stack">
            @csrf

            <div>
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: NTN Varsity Jacket" class="form-control">
                @error('nama')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-grid-2">
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="Retail" {{ old('kategori') === 'Retail' ? 'selected' : '' }}>Retail</option>
                        <option value="Konveksi" {{ old('kategori') === 'Konveksi' ? 'selected' : '' }}>Konveksi</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', 10) }}" min="0" class="form-control">
                    @error('stok')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}" min="0" placeholder="250000" class="form-control">
                @error('harga')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Foto Produk (JPG / PNG / WEBP, Maks 2MB)</label>
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-control">
                @error('gambar')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Spesifikasi bahan, sablon, dan ukuran..." class="form-control" style="resize: vertical;">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">Upload & Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
