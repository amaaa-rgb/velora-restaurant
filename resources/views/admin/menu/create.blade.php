<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Velora Restaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #faf4f1;
            color: #554447;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fffaf8;
            padding: 30px 20px;
            border-right: 1px solid #f0dfdc;
        }

        .brand {
            text-align: center;
            margin-bottom: 45px;
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            color: #ad6575;
            letter-spacing: 4px;
            font-size: 29px;
        }

        .brand p {
            color: #b99a65;
            font-size: 10px;
            letter-spacing: 4px;
        }

        .sidebar-title {
            font-size: 10px;
            color: #b9a5a2;
            letter-spacing: 2px;
            margin: 25px 10px 12px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #80696b;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 8px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #f1dfe0;
            color: #a95768;
        }

        .logout-btn {
            display: block;
            width: 100%;
            background: transparent;
            border: none;
            text-align: left;
            color: #80696b;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #f1dfe0;
            color: #a95768;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h3 {
            font-family: 'Playfair Display', serif;
            color: #704b53;
            font-size: 28px;
        }

        .admin-badge {
            background: #f1dfe0;
            color: #a95768;
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 12px;
        }

        .form-card {
            background: white;
            border: 1px solid #f0e2df;
            border-radius: 18px;
            padding: 30px;
            max-width: 850px;
        }

        .form-card h4 {
            font-family: 'Playfair Display', serif;
            color: #704b53;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #a18d8b;
            font-size: 12px;
            margin-bottom: 28px;
        }

        .form-label {
            color: #704b53;
            font-size: 13px;
            font-weight: 500;
        }

        .form-control,
        .form-select {
            border: 1px solid #ead8d6;
            background: #fffaf8;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ad6575;
            box-shadow: 0 0 0 3px rgba(173, 101, 117, .12);
        }

        textarea.form-control {
            min-height: 120px;
        }

        .btn-save {
            background: #ad6575;
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 13px;
        }

        .btn-save:hover {
            background: #874b5a;
            color: white;
        }

        .btn-back {
            background: #f1dfe0;
            color: #a95768;
            padding: 11px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-back:hover {
            background: #ead0d2;
            color: #874b5a;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 180px;
                padding: 20px 10px;
            }

            .main-content {
                margin-left: 180px;
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="brand">
        <h2>VELORA</h2>
        <p>RESTAURANT</p>
    </div>

    <div class="sidebar-title">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}">✦ Dashboard</a>
    <a href="{{ route('admin.menu.index') }}" class="active">♧ Data Menu</a>

    <div class="sidebar-title">ACCOUNT</div>

    <a href="{{ route('home') }}">⌂ Lihat Website</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">↪ Logout</button>
    </form>

</div>

<div class="main-content">

    <div class="topbar">
        <h3>Tambah Menu</h3>
        <div class="admin-badge">✦ Administrator</div>
    </div>

    <div class="form-card">

        <h4>Tambah Menu Restoran</h4>
        <p class="subtitle">Lengkapi informasi menu yang ingin ditambahkan.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Gambar Menu</label>
                <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png" required>
                <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control"
                    value="{{ old('nama_menu') }}" placeholder="Contoh: Beef Steak" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Main Course" {{ old('kategori') == 'Main Course' ? 'selected' : '' }}>Main Course</option>
                    <option value="Appetizer" {{ old('kategori') == 'Appetizer' ? 'selected' : '' }}>Appetizer</option>
                    <option value="Dessert" {{ old('kategori') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                    <option value="Beverage" {{ old('kategori') == 'Beverage' ? 'selected' : '' }}>Beverage</option>
                    <option value="Snack" {{ old('kategori') == 'Snack' ? 'selected' : '' }}>Snack</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Menu (Rp)</label>
                <input type="number" name="harga" class="form-control"
                    value="{{ old('harga') }}" placeholder="Contoh: 45000" min="0" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi Menu</label>
                <textarea name="deskripsi" class="form-control"
                    placeholder="Tuliskan deskripsi menu..." required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="d-flex gap-3">
                <a href="{{ route('admin.menu.index') }}" class="btn-back">Kembali</a>
                <button type="submit" class="btn-save">Simpan Menu</button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
