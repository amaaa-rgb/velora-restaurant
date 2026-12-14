
@extends('layouts.app')

@section('title', 'Detail Menu')

@section('styles')
<style>
    .detail-header {
        background: #f5e5e1;
        padding: 55px 0;
        text-align: center;
    }

    .detail-header h1 {
        font-family: Georgia, serif;
        color: #bd7882;
        font-size: 42px;
    }

    .detail-container {
        padding: 65px 0;
    }

    .detail-card {
        background: white;
        border: 1px solid #f0dfda;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 25px #bd788215;
    }

    .detail-image {
        width: 100%;
        height: 430px;
        object-fit: cover;
    }

    .detail-content {
        padding: 35px;
    }

    .detail-content h2 {
        font-family: Georgia, serif;
        color: #59413f;
        margin-top: 18px;
        margin-bottom: 15px;
    }

    .detail-category {
        display: inline-block;
        color: #bd7882;
        background: #f9eae7;
        padding: 7px 16px;
        border-radius: 20px;
        font-size: 13px;
    }

    .detail-price {
        color: #bd7882;
        font-size: 25px;
        font-weight: bold;
        margin-top: 20px;
    }

    .detail-description {
        color: #777;
        line-height: 1.8;
        margin-top: 20px;
    }

    .btn-back {
        display: inline-block;
        text-decoration: none;
        color: white;
        background: #bd7882;
        padding: 11px 25px;
        border-radius: 8px;
        margin-top: 25px;
        transition: .3s;
    }

    .btn-back:hover {
        background: #a9606c;
        color: white;
    }

    @media (max-width: 768px) {
        .detail-image {
            height: 280px;
        }

        .detail-content {
            padding: 25px;
        }

        .detail-header h1 {
            font-size: 34px;
        }
    }
</style>
@endsection

@section('content')

<div class="detail-header">
    <div class="container">
        <p style="color:#c7a36a;letter-spacing:3px">
            VELORA RESTAURANT
        </p>

        <h1>Menu Details</h1>

        <p class="text-muted mb-0">
            Kenali lebih dekat hidangan pilihan kami.
        </p>
    </div>
</div>

<section class="detail-container">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="detail-card">
                    <div class="row g-0">

                        <div class="col-md-6">
                            <img
                                src="{{ asset('images/menus/' . $menu->gambar) }}"
                                alt="{{ $menu->nama_menu }}"
                                class="detail-image"
                            >
                        </div>

                        <div class="col-md-6">
                            <div class="detail-content">

                                <span class="detail-category">
                                    {{ $menu->kategori }}
                                </span>

                                <h2>{{ $menu->nama_menu }}</h2>

                                <p class="detail-description">
                                    {{ $menu->deskripsi }}
                                </p>

                                <p class="detail-price">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </p>

                                <a href="{{ route('menu') }}" class="btn-back">
                                    ← Kembali ke Our Menu
                                </a>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
