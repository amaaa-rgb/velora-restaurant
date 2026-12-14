@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<section class="py-5">
    <div class="container py-4">

        <div class="text-center mb-5">
            <p style="color:#c7a36a">GET IN TOUCH</p>

            <h1 style="font-family:Georgia;color:#bd7882">
                Contact Us
            </h1>

            <p class="text-muted">
                Kami senang dapat menjadi bagian dari momen spesial Anda.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="bg-white rounded-4 p-4 shadow-sm text-center h-100">
                    <h5 style="color:#bd7882">Our Location</h5>
                    <p class="text-muted">
                        Jl. Jakarta No. 123, kota Jakarta pusat, Indonesia
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 p-4 shadow-sm text-center h-100">
                    <h5 style="color:#bd7882">Opening Hours</h5>
                    <p class="text-muted">
                        Setiap Hari<br>
                        10.00 - 22.00 WIB
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 p-4 shadow-sm text-center h-100">
                    <h5 style="color:#bd7882">Contact</h5>
                    <p class="text-muted">
                        +62 812-3456-7890<br>
                        info@velora.com
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
