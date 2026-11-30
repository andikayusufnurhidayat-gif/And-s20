<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-latar text-gray-200 font-sans antialiased min-h-screen flex flex-col">
    @include('partials.navbar')

    @if (session('sukses'))
        <div class="max-w-6xl w-full mx-auto px-4 mt-4">
            <div class="rounded-lg border border-green-700 bg-green-900/30 text-green-300 px-4 py-3 text-sm">{{ session('sukses') }}</div>
        </div>
    @endif
    @if (session('galat'))
        <div class="max-w-6xl w-full mx-auto px-4 mt-4">
            <div class="rounded-lg border border-red-700 bg-red-900/30 text-red-300 px-4 py-3 text-sm">{{ session('galat') }}</div>
        </div>
    @endif

    <main class="flex-1">
        @yield('isi')
    </main>

    <footer class="border-t border-garis mt-16">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between text-xs text-gray-500">
            <span class="font-bold text-aksen text-sm">{{ config('app.name') }}</span>
            <span>Toko game independen</span>
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Hak cipta dilindungi.</span>
        </div>
    </footer>
</body>
</html>
