
@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-800">
                Form Edit Kategori
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui informasi kategori yang dipilih.
            </p>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6">

                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Masukkan nama kategori"
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >

                @error('name')
                    <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                @enderror

                <p class="text-xs text-slate-500 mt-2">
                    Slug akan diperbarui secara otomatis berdasarkan nama kategori.
                </p>

            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">

                <a href="{{ route('admin.categories.index') }}"
                   class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

</div>
@endsection
