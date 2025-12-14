<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'sancosmetics') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #fff5f8; /* pastel pink */
            font-family: 'Figtree', sans-serif;
            color: #4a044e;
        }

        .navbar {
            background: linear-gradient(90deg, #ffb6c1, #ffe6f2); /* pink gradient */
            box-shadow: 0 2px 6px rgba(255, 182, 193, 0.3);
        }

        .navbar a {
            color: #6b0f3f;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .navbar a:hover {
            color: #d63384; /* bright pink hover */
        }

        header {
            background-color: #ffe6f2;
            border-bottom: 1px solid #f8bbd0;
        }

        main {
            background: #ffffff;
            margin: 30px auto;
            padding: 30px;
            border-radius: 16px;
            max-width: 1100px;
            box-shadow: 0 10px 25px rgba(255, 182, 193, 0.3);
        }

        .card {
            background: #fff0f6;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(255, 182, 193, 0.2);
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(255, 105, 180, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(255, 182, 193, 0.2);
            font-size: 13px;
        }

        th {
            background-color: #ffd6e7;
            color: #a83279;
            font-weight: 600;
            padding: 10px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-top: 1px solid #f8bbd0;
        }

        tr:hover {
            background-color: #fff0f6;
        }

        footer {
            text-align: center;
            color: #a83279;
            font-size: 14px;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen">
        <!-- 🔹 Navigation Bar -->
        <nav class="navbar py-4 px-6 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-pink-700">💄 sancosmetics </h1>
            @include('layouts.navigation')
        </nav>

        <!-- 🔹 Page Heading -->
        @isset($header)
            <header class="shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

       <!-- app.blade.php -->
        <main>
            @yield('content')
        </main>

        <!-- 🔹 Footer -->
        <footer>
            🌸 sancosmetics © 2025
        </footer>
    </div>
</body>
</html>
