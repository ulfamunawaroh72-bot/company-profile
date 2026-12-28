<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-20">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sriwijaya Digital Solution')</title>

    {{-- CSS Tailwind hasil build lokal (tanpa Node.js & tanpa internet) --}}
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}">
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- ========== NAVBAR ========== --}}
    <header class="sticky top-0 z-40 bg-slate-900/95 backdrop-blur border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-white font-extrabold tracking-tight">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"/>
                        <path stroke-linecap="round" d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"/>
                    </svg>
                </span>
                <span>Sriwijaya <span class="text-amber-400">Digital</span></span>
            </a>

            {{-- Menu desktop --}}
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-300">
                <a href="#beranda" class="hover:text-white transition">Beranda</a>
                <a href="#tentang" class="hover:text-white transition">Tentang</a>
                <a href="#layanan" class="hover:text-white transition">Layanan</a>
                <a href="#portofolio" class="hover:text-white transition">Portofolio</a>
                <a href="#kontak" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold transition">
                    Hubungi Kami
                </a>
            </nav>

            {{-- Tombol menu mobile --}}
            <button id="menu-toggle" type="button" class="md:hidden text-slate-200 p-2" aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Menu mobile --}}
        <nav id="menu-mobile" class="hidden md:hidden border-t border-slate-800 px-4 py-3 space-y-1 text-sm font-medium text-slate-300">
            <a href="#beranda" class="block py-2 hover:text-white">Beranda</a>
            <a href="#tentang" class="block py-2 hover:text-white">Tentang</a>
            <a href="#layanan" class="block py-2 hover:text-white">Layanan</a>
            <a href="#portofolio" class="block py-2 hover:text-white">Portofolio</a>
            <a href="#kontak" class="block py-2 text-amber-400 font-semibold">Hubungi Kami</a>
        </nav>
    </header>

    {{-- ========== ISI HALAMAN ========== --}}
    @yield('content')

    {{-- ========== FOOTER ========== --}}
    <footer class="bg-slate-950 text-slate-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <div class="flex items-center gap-2 text-white font-bold">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-blue-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"/>
                                <path stroke-linecap="round" d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
                            </svg>
                        </span>
                        Sriwijaya Digital Solution
                    </div>
                    <p class="mt-3 text-xs leading-relaxed max-w-xs">
                        Mitra rekayasa perangkat lunak, sistem informasi kustom, dan audit keamanan teknologi digital di Palembang, Sumatera Selatan.
                    </p>
                </div>

                <div>
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider">Tautan Cepat</h4>
                    <ul class="mt-3 space-y-2 text-xs">
                        <li><a href="#beranda" class="hover:text-white">Beranda</a></li>
                        <li><a href="#tentang" class="hover:text-white">Tentang Perusahaan</a></li>
                        <li><a href="#layanan" class="hover:text-white">Katalog Layanan</a></li>
                        <li><a href="#portofolio" class="hover:text-white">Portofolio Proyek</a></li>
                        <li><a href="#kontak" class="hover:text-white">Konsultasi Proyek</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider">Kontak Resmi</h4>
                    <ul class="mt-3 space-y-2 text-xs">
                        <li>Palembang, Sumatera Selatan</li>
                        <li>info@sriwijayadigital.co.id</li>
                        <li>+62 711 445566</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col md:flex-row justify-between gap-2 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Sriwijaya Digital Solution. All rights reserved.</p>
                <p>Praktikum Rekayasa Web — Full-Stack Laravel</p>
            </div>
        </div>
    </footer>

    {{-- ========== TOMBOL WHATSAPP MELAYANG ========== --}}
    @php
        $waNumber = '6285183314542'; // 085183314542 -> awalan 0 diganti 62
        $waText   = rawurlencode('Halo Sriwijaya Digital Solution, saya ingin berkonsultasi mengenai proyek.');
    @endphp
    <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer"
       aria-label="Chat via WhatsApp"
       class="fixed bottom-5 right-5 z-50 flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-500 hover:bg-emerald-400 text-white font-semibold text-sm shadow-lg transition hover:-translate-y-0.5">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2a10 10 0 0 0-8.5 15.2L2 22l4.9-1.5A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-2.9.9.9-2.8-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.6-1.2.1-.1 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3.9 2.5 1 2.7.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.7 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.2-.3-.2-.5-.3z"/>
        </svg>
        <span class="hidden sm:inline">Chat WhatsApp</span>
    </a>

    <script>
        document.getElementById('menu-toggle').addEventListener('click', function () {
            document.getElementById('menu-mobile').classList.toggle('hidden');
        });
    </script>
</body>
</html>