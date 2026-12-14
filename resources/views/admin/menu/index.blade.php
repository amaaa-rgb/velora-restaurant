
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu - Velora Restaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #faf4f1;
            color: #554447;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fffaf8;
            border-right: 1px solid #f0dfdc;
            padding: 30px 20px;
            z-index: 100;
        }

        .brand {
            text-align: center;
            margin-bottom: 45px;
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            color: #ad6575;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 3px;
            margin: 0;
        }

        .brand p {
            color: #b99a65;
            font-size: 11px;
            letter-spacing: 4px;
            margin: 3px 0;
        }

        .sidebar-title {
            color: #b99a65;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            margin: 25px 10px 12px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #806b6e;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #f1dfe0;
            color: #a95768;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: transparent;
            color: #806b6e;
            text-align: left;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
        }

        .logout-btn:hover {
            background: #f1dfe0;
            color: #a95768;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h3 {
            font-family: 'Playfair Display', serif;
            color: #704b53;
            font-size: 28px;
            margin: 0;
        }

        .admin-badge {
            background: #f1dfe0;
            color: #a95768;
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: #704b53;
            font-size: 23px;
            margin-bottom: 7px;
        }

        .section-desc {
            color: #a18c8d;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .table-card {
            background: #fff;
            border: 1px solid #f0e2df;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(112, 75, 83, .04);
        }

        .btn-pink {
            display: inline-block;
            background: #ad6575;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-family: 'Poppins', sans-serif;
            transition: .2s;
        }

        .btn-pink:hover {
            background: #925363;
            color: white;
        }

        .btn-edit {
            background: #b99a65;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 10px;
            text-decoration: none;
            font-size: 11px;
        }

        .btn-delete {
            background: #b85c69;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 11px;
        }

        .menu-image {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
        }

        table.dataTable thead th {
            background: #faf4f1;
            color: #704b53;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 1px solid #f0dfdc !important;
        }

        table.dataTable tbody td {
            color: #665457;
            font-size: 12px;
            vertical-align: middle;
        }

        .dataTables_wrapper {
            font-size: 12px;
            color: #806b6e;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #ead8d8;
            border-radius: 7px;
            padding: 6px 9px;
            outline: none;
            background: white;
            color: #554447;
        }

        /* PAGINATION VELORA - OVERRIDE BOOTSTRAP DAN DATATABLES */
        #menuTable_wrapper .dataTables_paginate .pagination .page-item .page-link,
        #menuTable_wrapper .dataTables_paginate .paginate_button {
            background: #fffaf8 !important;
            background-color: #fffaf8 !important;
            color: #806b6e !important;
            border: 1px solid #f0dfdc !important;
            box-shadow: none !important;
            text-decoration: none !important;
        }

        #menuTable_wrapper .dataTables_paginate .pagination .page-item.active .page-link,
        #menuTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #ad6575 !important;
            background-color: #ad6575 !important;
            color: #ffffff !important;
            border-color: #ad6575 !important;
        }

        #menuTable_wrapper .dataTables_paginate .pagination .page-item .page-link:hover,
        #menuTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f1dfe0 !important;
            background-color: #f1dfe0 !important;
            color: #a95768 !important;
            border-color: #f1dfe0 !important;
        }

        #menuTable_wrapper .dataTables_paginate .pagination .page-item.disabled .page-link,
        #menuTable_wrapper .dataTables_paginate .paginate_button.disabled {
            background: #fffaf8 !important;
            background-color: #fffaf8 !important;
            color: #c5b5b5 !important;
            border-color: #f0dfdc !important;
            opacity: 1 !important;
        }

        #menuTable_wrapper .dataTables_paginate .paginate_button:focus,
        #menuTable_wrapper .dataTables_paginate .page-link:focus {
            outline: none !important;
            box-shadow: none !important;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main-content {
                margin-left: 190px;
                padding: 25px 15px;
            }

            .table-card {
                overflow-x: auto;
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
            <h3>Data Menu</h3>
            <span class="admin-badge">✦ Administrator</span>
        </div>

        <h4 class="section-title">Kelola Menu Restoran</h4>
        <p class="section-desc">
            Tambahkan, ubah, dan kelola daftar menu Velora Restaurant.
        </p>

        <div class="table-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h5 style="font-family: 'Playfair Display', serif; color:#704b53; margin:0;">
                        Daftar Menu
                    </h5>
                    <small style="color:#a18c8d;">Data menu restoran Velora</small>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.menu.exportPdf') }}" class="btn-pink">
                        Export PDF
                    </a>

                    <a href="{{ route('admin.menu.create') }}" class="btn-pink">
                        + Tambah Menu
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="menuTable" class="table table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>ID Menu</th>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($menus as $menu)
                        <tr>
                            <td>{{ $menu->id }}</td>

                            <td>
                                @if($menu->gambar)
                                    <img
                                        src="{{ asset('images/menus/' . $menu->gambar) }}"
                                        class="menu-image"
                                        alt="{{ $menu->nama_menu }}"
                                    >
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $menu->nama_menu }}</td>
                            <td>{{ $menu->kategori }}</td>
                            <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td>{{ $menu->deskripsi }}</td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.menu.destroy', $menu->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#menuTable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Belum ada data menu",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        });
    </script>

</body>
</html>
