
@extends('layouts.app')

@section('title', 'Our Menu')

@section('styles')
<style>
    .menu-header {
        background: #f5e5e1;
        padding: 65px 0;
        text-align: center;
    }

    .menu-header h1 {
        font-family: Georgia, serif;
        color: #bd7882;
        font-size: 48px;
    }

    .menu-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #f0dfda;
        height: 100%;
        transition: .3s;
    }

    .menu-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 25px #bd788230;
    }

    .menu-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    .menu-card h5 {
        font-family: Georgia, serif;
        color: #59413f;
    }

    .menu-price {
        color: #bd7882;
        font-weight: bold;
    }

    .category-label {
        color: #bd7882;
        background: #f9eae7;
        padding: 5px 13px;
        border-radius: 20px;
        font-size: 12px;
    }

    .btn-detail {
        display: inline-block;
        width: 100%;
        text-align: center;
        text-decoration: none;
        background: #bd7882;
        color: white;
        padding: 9px 12px;
        border-radius: 8px;
        margin-top: 15px;
        transition: .3s;
        font-size: 14px;
    }

    .btn-detail:hover {
        background: #a9606c;
        color: white;
    }

    /* Pagination */
    .pagination {
        margin-top: 35px;
        margin-bottom: 20px;
        gap: 8px;
    }

    .pagination .page-link {
        color: #bd7882;
        background-color: #fffaf8;
        border: 1px solid #e8c9c7;
        border-radius: 8px !important;
        padding: 10px 17px;
        transition: .3s;
        box-shadow: none;
    }

    .pagination .page-link:hover {
        color: white;
        background-color: #bd7882;
        border-color: #bd7882;
    }

    .pagination .page-item.active .page-link {
        color: white;
        background-color: #bd7882;
        border-color: #bd7882;
    }

    .pagination .page-item.disabled .page-link {
        color: #cbb8b5;
        background-color: #f9efec;
        border-color: #eadbd8;
    }

    .pagination .page-link:focus {
        box-shadow: 0 0 0 0.2rem #bd788230;
    }

    .pagination-container {
        margin-top: 45px;
        margin-bottom: 35px;
    }
</style>
@endsection

@section('content')

<div class="menu-header">
    <div class="container">
        <p style="color:#c7a36a;letter-spacing:3px">
            DISCOVER OUR DELICIOUS FOOD
        </p>

        <h1>Our Menu</h1>

        <p class="text-muted">
            Temukan berbagai pilihan hidangan favorit dari Velora Restaurant.
        </p>
    </div>
</div>

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h3 style="font-family:Georgia;color:#bd7882">
                Delicious Selection
            </h3>

            <p class="text-muted">
                Semua hidangan pilihan kami tersedia di sini.
            </p>
        </div>

        <div class="row g-4">

            @forelse($menus as $menu)

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="menu-card">

                        <img
                            src="{{ asset('images/menus/' . $menu->gambar) }}"
                            alt="{{ $menu->nama_menu }}"
                        >

                        <div class="p-3">
                            <span class="category-label">
                                {{ $menu->kategori }}
                            </span>

                            <h5 class="mt-3">
                                {{ $menu->nama_menu }}
                            </h5>

                            <p class="text-muted small">
                                {{ $menu->deskripsi }}
                            </p>

                            <p class="menu-price mb-0">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </p>

                            <a href="{{ route('menu.detail', $menu->id) }}"
                               class="btn-detail">
                                Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <h4 style="color:#bd7882">
                        Menu Belum Tersedia
                    </h4>

                    <p class="text-muted">
                        Silakan kembali lagi nanti untuk melihat menu kami.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- Navigasi Halaman --}}
        @if($menus->hasPages())
            <div class="pagination-container">
                <div class="d-flex justify-content-center">
                    {{ $menus->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif

    </div>
</section>

@endsection
