@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('page_title', 'Manajemen Kategori Layanan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-sm text-slate-500">Daftar bidang pengelompokan layanan perusahaan.</p>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold rounded-lg shadow transition">
            + Tambah Kategori Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <th class="py-3 px-6 w-16">No</th>
                    <th class="py-3 px-6">Nama Kategori</th>
                    <th class="py-3 px-6">Slug URL</th>
                    <th class="py-3 px-6 text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($categories as $index => $cat)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-6 text-slate-500 font-mono text-xs">
                            {{ $categories->firstItem() + $index }}
                        </td>
                        <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $cat->name }}</td>
                        <td class="py-3.5 px-6 text-slate-500 font-mono text-xs">{{ $cat->slug }}</td>
                        <td class="py-3.5 px-6 text-center space-x-2">
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kategori ini? Layanan di dalam kategori ini juga akan terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400 text-sm">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-200">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
