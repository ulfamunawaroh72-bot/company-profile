@extends('layouts.admin')
@section('title', 'Tambah Layanan')
@section('page_title', 'Form Tambah Katalog Layanan Baru')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-8">
        <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Pilihan Kategori (Dropdown Dinamis) -->
            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">
                    Kategori Layanan *
                </label>

                <select id="category_id" name="category_id" required
                    class="w-full px-4 py-2.5 rounded-lg bg-white border @error('category_id') border-rose-500 @else border-slate-300 @enderror text-slate-800 text-sm focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Judul Layanan -->
            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">
                    Judul Layanan *
                </label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                    placeholder="Contoh: Pengembangan Aplikasi Mobile Android"
                    class="w-full px-4 py-2.5 rounded-lg bg-white border @error('title') border-rose-500 @else border-slate-300 @enderror text-slate-800 text-sm focus:outline-none focus:border-blue-500">
                @error('title')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kode Ikon Opsional -->
            <div>
                <label for="icon" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">
                    Kode Ikon (Opsional)
                </label>
                <input type="text" id="icon" name="icon" value="{{ old('icon') }}"
                    placeholder="Contoh: code, server, cloud"
                    class="w-full px-4 py-2.5 rounded-lg bg-white border border-slate-300 text-slate-800 text-sm focus:outline-none focus:border-blue-500">
            </div>

            <!-- Deskripsi Lengkap -->
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">
                    Deskripsi Lengkap *
                </label>
                <textarea id="description" name="description" rows="5" required
                    placeholder="Tuliskan penjabaran layanan secara mendetail..."
                    class="w-full px-4 py-2.5 rounded-lg bg-white border @error('description') border-rose-500 @else border-slate-300 @enderror text-slate-800 text-sm focus:outline-none focus:border-blue-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center space-x-3 pt-3">
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow transition">
                    Simpan Layanan
                </button>
                <a href="{{ route('admin.services.index') }}" class="px-6 py-2.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-sm transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
