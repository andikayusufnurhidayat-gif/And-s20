<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-latar text-gray-200 font-sans antialiased min-h-screen flex flex-col">
    {{-- Hiasan latar: cahaya melayang, pola titik, kursor bercahaya, garis progres scroll --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div data-orb class="orb orb-kuning"></div>
        <div data-orb class="orb orb-merah"></div>
        <div class="pola-titik absolute inset-0"></div>
        <canvas data-kunang class="absolute inset-0 h-full w-full"></canvas>
    </div>
    <div class="grain" aria-hidden="true"></div>
    <div data-kursor class="kursor-cahaya" aria-hidden="true"></div>
    <div data-progres class="progres-scroll" aria-hidden="true"></div>

    @include('partials.navbar')
    @include('partials.sambutan')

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

    <main data-halaman class="flex-1">
        @yield('isi')
    </main>

    @php $adminFooter = auth()->check() && auth()->user()->isAdmin(); @endphp
    <footer class="border-t border-garis bg-latar mt-16">
        <div class="max-w-[1360px] mx-auto px-6 md:px-10 py-6 grid gap-2 md:grid-cols-3 md:items-center text-xs text-gray-500">
            <span class="font-bold text-aksen text-sm">{{ config('app.name') }}</span>
            <span>{{ $adminFooter ? 'Panel administrasi / Toko game independen' : 'Temukan cerita baru. Dukung karya independen.' }}</span>
            <span class="md:text-right">&copy; {{ date('Y') }} {{ config('app.name') }}. Hak cipta dilindungi.</span>
        </div>
    </footer>
</body>
</html>
