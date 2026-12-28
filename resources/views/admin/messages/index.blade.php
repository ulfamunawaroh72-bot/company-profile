
@extends('layouts.admin')

@section('title', 'Kotak Masuk Klien')
@section('page_title', 'Kotak Masuk Klien')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">

    <div class="p-6 border-b border-slate-200">
        <h2 class="text-lg font-bold text-slate-800">
            Daftar Pesan dari Pengunjung
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Kelola pesan dan pertanyaan yang dikirim melalui website.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Pengirim</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Subjek</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($messages as $message)
                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-4">
                            {{ $messages->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $message->sender_name }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $message->sender_email }}
                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ $message->subject }}
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $message->created_at->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4">
                            @if($message->is_read)
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                    Sudah Dibaca
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                    Belum Dibaca
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('admin.messages.show', $message->id) }}"
                                   class="text-blue-600 font-semibold hover:underline">
                                    Detail
                                </a>

                                <form action="{{ route('admin.messages.destroy', $message->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="text-rose-600 font-semibold hover:underline">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                            Belum ada pesan masuk.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="p-6 border-t border-slate-200">
        {{ $messages->links() }}
    </div>

</div>
@endsection
