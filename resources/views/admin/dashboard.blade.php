<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Velora Restaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: #faf4f1;
        color: #554447;
    }

    /* SIDEBAR */
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #fffaf8;
        padding: 30px 20px;
        border-right: 1px solid #f0dfdc;
        display: flex;
        flex-direction: column;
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
        width: 100%;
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

    /* LOGOUT */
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
        transition: .3s;
    }

    .logout-btn:hover {
        background: #f1dfe0;
        color: #a95768;
    }

    /* MAIN CONTENT */
    .main-content {
        margin-left: 250px;
        padding: 35px 40px;
        min-height: 100vh;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .topbar h3 {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        color: #704b53;
    }

    .admin-badge {
        background: #f1dfe0;
        color: #a95768;
        padding: 10px 18px;
        border-radius: 30px;
        font-size: 12px;
    }

    /* WELCOME */
    .welcome {
        background: linear-gradient(120deg, #ad6575, #c58b91);
        color: white;
        padding: 35px;
        border-radius: 18px;
        margin-bottom: 30px;
    }

    .welcome h2 {
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .welcome p {
        font-size: 13px;
        color: #fff0f0;
        margin-bottom: 0;
        line-height: 1.8;
    }

    /* SECTION */
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 20px;
        color: #704b53;
    }

    /* STATISTICS */
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        border: 1px solid #f0e2df;
        height: 100%;
        transition: .3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(100, 60, 60, .08);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f7e9e7;
        border-radius: 12px;
        font-size: 21px;
        margin-bottom: 18px;
    }

    .stat-card p {
        color: #a18d8b;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .stat-card h3 {
        color: #ad6575;
        font-size: 27px;
        font-weight: 600;
    }

    /* QUICK ACCESS */
    .quick-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        border: 1px solid #f0e2df;
        height: 100%;
    }

    .quick-card h5 {
        font-family: 'Playfair Display', serif;
        color: #704b53;
        margin-bottom: 12px;
    }

    .quick-card p {
        color: #998785;
        font-size: 12px;
        line-height: 1.8;
    }

    .btn-pink {
        background: #ad6575;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        text-decoration: none;
        font-size: 12px;
        display: inline-block;
        transition: .3s;
    }

    .btn-pink:hover {
        background: #874b5a;
        color: white;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .sidebar {
            width: 190px;
            padding: 20px 12px;
        }

        .main-content {
            margin-left: 190px;
            padding: 25px 18px;
        }

        .topbar h3 {
            font-size: 22px;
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

    <a href="{{ route('admin.dashboard') }}" class="active">
        ✦ Dashboard
    </a>

    <a href="{{ route('admin.menu.index') }}">
        ♧ Data Menu
    </a>

    <div class="sidebar-title">ACCOUNT</div>

    <a href="{{ route('home') }}">
        ⌂ Lihat Website
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">
        ↪ Logout
    </button>
</form>

</div>

<div class="main-content">

    <div class="topbar">
        <h3>Dashboard</h3>
        <div class="admin-badge">✦ Administrator</div>
    </div>

    <div class="welcome">
        <h2>Welcome Back, Admin!</h2>
        <p>
            Selamat datang di halaman pengelolaan Velora Restaurant.
            Kelola menu restoran Anda dengan mudah melalui dashboard ini.
        </p>
    </div>

    <h4 class="section-title">Overview</h4>

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">♧</div>
                <p>Total Menu</p>
                <h3>{{ \App\Models\Menu::count() }}</h3>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">✦</div>
                <p>Kategori Menu</p>
                <h3>{{ \App\Models\Menu::distinct('kategori')->count('kategori') }}</h3>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">♡</div>
                <p>Status Website</p>
                <h3 style="font-size: 21px;">Aktif</h3>
            </div>
        </div>

    </div>

    <h4 class="section-title">Quick Access</h4>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="quick-card">
                <h5>Kelola Menu Restoran</h5>
                <p>
                    Tambahkan menu baru, ubah informasi menu,
                    perbarui harga, dan hapus menu yang sudah tidak tersedia.
                </p>
                <a href="{{ route('admin.menu.index') }}" class="btn-pink">
                    Kelola Menu →
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="quick-card">
                <h5>Lihat Website</h5>
                <p>
                    Lihat tampilan halaman utama Velora Restaurant
                    seperti yang dilihat oleh pengunjung.
                </p>
                <a href="{{ route('home') }}" class="btn-pink">
                    Buka Website →
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
