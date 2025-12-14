<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'sancosmetics') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(180deg, #e0f2ff 0%, #f5faff 100%);
            font-family: 'Figtree', sans-serif;
        }

        .auth-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(173, 216, 230, 0.4);
            padding: 2rem;
            width: 100%;
            max-width: 420px;
            text-align: center;
            transition: 0.3s;
        }

        .auth-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(173, 216, 230, 0.5);
        }

        .auth-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2563eb;
            margin-bottom: 1rem;
        }

        .auth-footer {
            margin-top: 1rem;
            font-size: 0.875rem;
            color: #64748b;
        }

        .wave-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: -1;
        }
    </style>
</head>

<body class="antialiased flex items-center justify-center min-h-screen relative overflow-hidden">
    <!-- 🔹 Soft wave background -->
    <svg class="wave-bg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="#bae6fd" fill-opacity="1" d="M0,160L60,170.7C120,181,240,203,360,197.3C480,192,600,160,720,165.3C840,171,960,213,1080,202.7C1200,192,1320,128,1380,96L1440,64L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z"></path>
    </svg>

    <!-- 🔹 Main auth container -->
    <div class="auth-card">
        <h1 class="auth-title">🌸 {{ config('app.name', 'sancosmetics') }}</h1>
        {{ $slot }}

        <div class="auth-footer">
            <p>✨ Welcome to your pastel dashboard ✨</p>
        </div>
    </div>
</body>
</html>
