@extends('layouts.admin')
@section('title', 'Kelola Layanan')
@section('page_title', 'Manajemen Katalog Layanan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-sm text-slate-500">Daftar jasa dan solusi IT yang ditawarkan perusahaan.</p>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold rounded-lg shadow transition">
            + Tambah Layanan Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <th class="py-3 px-6 w-16">No</th>
                    <th class="py-3 px-6">Judul Layanan</th>
                    <th class="py-3 px-6">Kategori</th>
                    <th class="py-3 px-6">Deskripsi Singkat</th>
                    <th class="py-3 px-6 text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($services as $index => $srv)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-6 text-slate-500 font-mono text-xs">
                            {{ $services->firstItem() + $index }}
                        </td>
                        <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $srv->title }}</td>
                        <td class="py-3.5 px-6">
                            <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700">
                                {{ $srv->category->name }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-slate-600 text-xs truncate max-w-xs">
                            {{ Str::limit($srv->description, 60) }}
                        </td>
                        <td class="py-3.5 px-6 text-center space-x-2">
                            <a href="{{ route('admin.services.edit', $srv->id) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.services.destroy', $srv->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400 text-sm">Belum ada data layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-200">
            {{ $services->links() }}
        </div>
    </div>
@endsection
