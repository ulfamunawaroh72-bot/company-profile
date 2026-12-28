
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Sriwijaya Digital CMS</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col justify-between shrink-0">

            <div>
                <div class="h-16 flex items-center px-6 border-b border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold mr-2.5">
                        SD
                    </span>
                    <span class="font-bold text-white">Panel Admin CMS</span>
                </div>

                <nav class="p-4 space-y-2 text-sm">

                    <!-- DASHBOARD -->
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : '' }}">
                        📊 Ringkasan Dashboard
                    </a>

                    <!-- KATEGORI -->
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.categories.index') }}"
                           class="flex items-center px-3 py-2.5 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-800 text-white' : '' }}">
                            🗂️ Master Kategori
                        </a>
                    @endif

                    <!-- LAYANAN -->
                    <a href="{{ route('admin.services.index') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.services.*') ? 'bg-slate-800 text-white' : '' }}">
                        🛠️ Kelola Layanan
                    </a>

                    <!-- PORTOFOLIO -->
                    <a href="{{ route('admin.portfolios.index') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.portfolios.*') ? 'bg-slate-800 text-white' : '' }}">
                        🖼️ Galeri Portofolio
                    </a>

                    <!-- KOTAK MASUK -->
                    @php
                        $unreadMessages = \App\Models\Message::where('is_read', false)->count();
                    @endphp

                    <a href="{{ route('admin.messages.index') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.messages.*') ? 'bg-slate-800 text-white' : '' }}">

                        <span>✉️ Kotak Masuk Klien</span>

                        @if($unreadMessages > 0)
                            <span class="bg-rose-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                                {{ $unreadMessages }}
                            </span>
                        @endif

                    </a>

                    <!-- PENGATURAN SITUS -->
                    <a href="{{ route('admin.settings.edit') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800 text-white' : '' }}">
                        ⚙️ Pengaturan Situs
                    </a>

                </nav>
            </div>

            <!-- INFORMASI USER -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/50">

                <p class="text-xs font-bold text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-amber-400 mt-1">
                    ROLE: {{ auth()->user()->role }}
                </p>

                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf

                    <button type="submit"
                        class="w-full py-2 px-3 rounded-lg bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700">
                        Keluar (Logout)
                    </button>
                </form>

            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col">

            <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
                <h1 class="text-lg font-bold">
                    @yield('page_title', 'Ringkasan Sistem')
                </h1>

                <a href="{{ route('home') }}" target="_blank"
                   class="text-xs font-semibold text-blue-700 hover:underline">
                    Lihat Website Publik ↗
                </a>
            </header>

            <!-- KONTEN HALAMAN -->
            <main class="p-8 flex-1">

                <!-- NOTIFIKASI BERHASIL -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 text-emerald-800 text-sm">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                <!-- NOTIFIKASI ERROR -->
                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 text-rose-700 text-sm">
                        <p class="font-semibold mb-2">Terjadi kesalahan:</p>

                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>
