@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section style="
    min-height:520px;
    background:linear-gradient(90deg,#fff3edee,#fff3ed88),
    url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1600') center/cover;
    display:flex;
    align-items:center;
">
    <div class="container py-5">
        <div class="col-lg-7">
            <p style="color:#c7a36a;font-size:22px">
                Welcome to
            </p>

            <h1 style="font-size:75px;color:#bd7882;font-weight:bold">
                VELORA
            </h1>

            <h2 style="letter-spacing:8px">RESTAURANT</h2>

            <h4 class="mt-3" style="font-style:italic">
                A Taste of Elegance
            </h4>

            <p class="mt-3">
                Nikmati pengalaman bersantap istimewa dengan
                hidangan lezat dan suasana yang nyaman bersama
                Velora Restaurant.
            </p>

            <a href="{{ route('menu') }}" class="btn btn-velora mt-3">
                Explore Our Menu →
            </a>
        </div>
    </div>
</section>

<section class="py-5 text-center">
    <div class="container">
        <p style="color:#c7a36a">WELCOME TO OUR RESTAURANT</p>

        <h2 style="color:#bd7882;font-family:Georgia">
            A Special Place for Special Moments
        </h2>

        <p class="text-muted mt-3">
            Hadirkan momen istimewa melalui hidangan
            pilihan dengan cita rasa yang berkesan.
        </p>

        <a href="{{ route('about') }}" class="btn btn-velora mt-3">
            Discover More
        </a>
    </div>
</section>

@endsection
