@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <p style="color:#c7a36a">GET TO KNOW US</p>
            <h1 style="color:#bd7882;font-family:Georgia">
                About Velora
            </h1>
        </div>

        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=900"
                    class="img-fluid rounded-4 shadow"
                    alt="Velora Restaurant"
                >
            </div>

            <div class="col-lg-6">
                <h2 style="font-family:Georgia;color:#bd7882">
                    A Taste of Elegance
                </h2>

                <p class="mt-3" style="line-height:2">
                    Velora Restaurant merupakan tempat bersantap
                    yang menghadirkan pengalaman kuliner dengan
                    cita rasa istimewa dan suasana yang nyaman.
                </p>

                <p style="line-height:2">
                    Kami berkomitmen untuk menyajikan hidangan
                    berkualitas serta memberikan pengalaman
                    terbaik bagi setiap pengunjung.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
