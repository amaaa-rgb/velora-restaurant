<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Velora Restaurant</title>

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
            min-height: 100vh;
            background: #f8efeb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: flex;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(80, 45, 45, 0.15);
        }

        .image-section {
            width: 52%;
            position: relative;
            background:
                linear-gradient(rgba(35, 20, 20, 0.35), rgba(35, 20, 20, 0.55)),
                url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=85');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            padding: 55px;
            color: white;
        }

        .image-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            margin-bottom: 15px;
        }

        .image-section p {
            font-size: 14px;
            line-height: 1.8;
            max-width: 390px;
            color: #f8eeee;
        }

        .login-section {
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
        }

        .brand {
            text-align: center;
            margin-bottom: 40px;
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 39px;
            color: #a95768;
            letter-spacing: 5px;
            font-weight: 700;
        }

        .brand span {
            color: #b99a65;
            font-size: 12px;
            letter-spacing: 5px;
        }

        .brand h3 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            color: #553b3e;
            margin-top: 35px;
        }

        .brand p {
            color: #999;
            font-size: 13px;
            margin-top: 8px;
        }

        .form-label {
            color: #60494a;
            font-size: 13px;
            font-weight: 500;
        }

        .form-control {
            padding: 13px 15px;
            border: 1px solid #ead8d6;
            border-radius: 10px;
            background: #fffaf8;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #b76d7c;
            box-shadow: 0 0 0 3px rgba(183, 109, 124, 0.12);
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: #ad6575;
            color: white;
            font-size: 14px;
            font-weight: 500;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #874b5a;
            color: white;
            transform: translateY(-2px);
        }

        .footer-text {
            text-align: center;
            color: #aaa;
            font-size: 11px;
            margin-top: 35px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                flex-direction: column;
            }

            .image-section {
                width: 100%;
                min-height: 230px;
                padding: 30px;
            }

            .image-section h1 {
                font-size: 32px;
            }

            .login-section {
                width: 100%;
                padding: 40px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="image-section">
        <div>
            <h1>Welcome to Velora</h1>
            <p>
                Experience elegance in every dish.
                Manage your restaurant with ease and bring
                a delightful dining experience to everyone.
            </p>
        </div>
    </div>

    <div class="login-section">
        <div class="login-card">

            <div class="brand">
                <h2>VELORA</h2>
                <span>RESTAURANT</span>

                <h3>Admin Login</h3>
                <p>Silakan masuk ke akun admin Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-login">
                    Login
                </button>
            </form>

            <div class="footer-text">
                © 2026 Velora Restaurant
                <br>
                Elegant Dining Experience
            </div>

        </div>
    </div>

</div>

</body>
</html>
