
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Eksekutif CMS')

@section('content')

    <!-- KARTU STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl border shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">
                Total Kategori
            </p>
            <p class="text-3xl font-bold text-slate-900 mt-2">
                {{ $stats['total_categories'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Bidang klasifikasi aktif
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl border shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">
                Katalog Layanan
            </p>
            <p class="text-3xl font-bold text-blue-700 mt-2">
                {{ $stats['total_services'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Layanan tampil di beranda
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl border shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">
                Proyek Portofolio
            </p>
            <p class="text-3xl font-bold text-indigo-700 mt-2">
                {{ $stats['total_portfolios'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Karya terdokumentasi
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl border border-rose-200 shadow-sm">
            <p class="text-xs font-semibold text-rose-600 uppercase">
                Pesan Belum Dibaca
            </p>
            <p class="text-3xl font-bold text-rose-600 mt-2">
                {{ $stats['unread_messages'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Perlu tindak lanjut segera
            </p>
        </div>

    </div>

    <!-- TABEL PESAN TERBARU -->
    <div class="bg-white rounded-xl border shadow-sm overflow-hidden">

        <div class="px-6 py-4 border-b">
            <h2 class="font-bold text-slate-800 text-sm">
                5 Pesan Masuk Terbaru dari Pengunjung
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Diambil langsung dari tabel messages
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <th class="py-3 px-6">Pengirim</th>
                        <th class="py-3 px-6">Subjek</th>
                        <th class="py-3 px-6">Waktu Masuk</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($recentMessages as $msg)

                        <tr>
                            <td class="py-3 px-6">
                                <p class="font-semibold">
                                    {{ $msg->sender_name }}
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ $msg->sender_email }}
                                </p>
                            </td>

                            <td class="py-3 px-6">
                                {{ $msg->subject }}
                            </td>

                            <td class="py-3 px-6 text-xs text-slate-500">
                                {{ $msg->created_at->diffForHumans() }}
                            </td>

                            <td class="py-3 px-6">

                                @if($msg->is_read)
                                    <span class="px-2 py-1 rounded-full text-xs bg-slate-100 text-slate-600">
                                        Sudah Dibaca
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-800">
                                        Baru / Belum Dibaca
                                    </span>
                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">
                                Belum ada pesan masuk dari pengunjung.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

@endsection
