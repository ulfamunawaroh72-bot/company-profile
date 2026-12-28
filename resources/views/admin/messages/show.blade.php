
@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page_title', 'Detail Pesan Klien')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-6 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Detail Pesan
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi pesan dari pengunjung website.
                </p>
            </div>

            @if($message->is_read)
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                    Sudah Dibaca
                </span>
            @else
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                    Belum Dibaca
                </span>
            @endif
        </div>

        <div class="p-6 space-y-5">

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-1">
                    Nama Pengirim
                </p>
                <p class="text-sm font-semibold text-slate-800">
                    {{ $message->sender_name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-1">
                    Email Pengirim
                </p>
                <p class="text-sm text-slate-800">
                    {{ $message->sender_email }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-1">
                    Subjek Pesan
                </p>
                <p class="text-sm text-slate-800">
                    {{ $message->subject }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-1">
                    Tanggal Dikirim
                </p>
                <p class="text-sm text-slate-800">
                    {{ $message->created_at->format('d F Y, H:i') }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase mb-2">
                    Isi Pesan
                </p>

                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $message->message_body }}
                </div>
            </div>

        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end">

            <a href="{{ route('admin.messages.index') }}"
               class="px-5 py-2.5 rounded-lg bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700">
                Kembali ke Kotak Masuk
            </a>

        </div>

    </div>

</div>
@endsection
