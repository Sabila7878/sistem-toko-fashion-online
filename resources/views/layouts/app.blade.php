<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- App Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gradient-to-r from-pink-100 via-purple-100 to-indigo-100 py-10 text-gray-700 mt-12">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
                <!-- Tentang -->
                <div>
                    <h4 class="text-pink-600 font-bold mb-2">Tentang Ilmaa Collections</h4>
                    <p>
                        Ilmaa Collections adalah brand fashion lokal yang menghadirkan gaya elegan, feminin, dan trendi untuk perempuan Indonesia.
                    </p>
                </div>

                <!-- Navigasi -->
                <div>
                    <h4 class="text-pink-600 font-bold mb-2">Navigasi</h4>
                    <ul class="space-y-1">
                        <li><a href="{{ url('/') }}" class="hover:underline">Beranda</a></li>
                        <li><a href="{{ url('/produk') }}" class="hover:underline">Produk</a></li>
                        <li><a href="{{ url('/tentang-kami') }}" class="hover:underline">Tentang Kami</a></li>
                    </ul>
                </div>
                <!-- Hubungi Kami -->
                <div>
                    <h4 class="text-pink-600 font-bold mb-2">Hubungi Kami</h4>
                    <p>Email: <a href="mailto:ilmaacollections@gmail.com" class="text-pink-700 hover:underline">ilmaacollections@gmail.com</a></p>
                    <p>WhatsApp: <a href="https://wa.me/6285840339180" class="text-pink-700 hover:underline">0858 4039 3180</a></p>
                    <div class="flex space-x-3 mt-2 text-xl">
                        <a href="https://www.instagram.com/ilmaa.sabila?igsh=eHluNGd6a3o0ZXRm&utm_source=qr" class="hover:text-pink-600"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@ilmaa.sabila" class="hover:text-pink-600"><i class="fab fa-tiktok"></i></a>
                        <a href="https://wa.me/6285840339180" class="hover:text-pink-600"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://twitter.com/ilmaa_sabila" class="hover:text-pink-600"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>

            <p class="text-center text-xs text-gray-500 mt-10">
                &copy; 2025 Ilmaa Collections. All rights reserved.
            </p>
        </footer>
    </div>
</body>
</html>
