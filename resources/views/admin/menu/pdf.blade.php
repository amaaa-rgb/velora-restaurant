<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu Velora Restaurant</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #554447;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #ad6575;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #80696b;
            margin: 4px;
        }

        .line {
            border-bottom: 2px solid #ad6575;
            margin: 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1dfe0;
            color: #704b53;
            padding: 10px 6px;
            border: 1px solid #d9bfc1;
        }

        td {
            padding: 8px 6px;
            border: 1px solid #e5d5d3;
            text-align: center;
        }

        .gambar {
            width: 65px;
            height: 50px;
        }

        .deskripsi {
            text-align: left;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            color: #80696b;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>VELORA RESTAURANT</h1>
        <p>LAPORAN DATA MENU RESTORAN</p>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>ID Menu</th>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($menus as $menu)
                <tr>
                    <td>{{ $menu->id }}</td>

                    <td>
                        @php
                            $path = public_path('images/menus/' . $menu->gambar);
                        @endphp

                        @if(file_exists($path))
                            <img src="{{ $path }}" class="gambar">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td class="deskripsi">{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Menu: {{ $menus->count() }}</p>
        <p>Velora Restaurant</p>
    </div>

</body>
</html>
