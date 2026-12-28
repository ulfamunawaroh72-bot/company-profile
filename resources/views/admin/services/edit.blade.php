
@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page_title', 'Edit Katalog Layanan')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-800">
                Form Edit Layanan
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui informasi layanan perusahaan.
            </p>
        </div>

        <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 space-y-5">

                <!-- KATEGORI -->
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-2">
                        Kategori Layanan
                    </label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- JUDUL -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">
                        Judul Layanan
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $service->title) }}"
                        placeholder="Masukkan judul layanan"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('title')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ICON -->
                <div>
                    <label for="icon" class="block text-sm font-semibold text-slate-700 mb-2">
                        Icon Layanan
                    </label>

                    <input
                        type="text"
                        name="icon"
                        id="icon"
                        value="{{ old('icon', $service->icon) }}"
                        placeholder="Contoh: server, code, shield"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                    @error('icon')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- DESKRIPSI -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                        Deskripsi Layanan
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        placeholder="Masukkan deskripsi layanan"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >{{ old('description', $service->description) }}</textarea>

                    @error('description')
                        <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- TOMBOL -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">

                <a href="{{ route('admin.services.index') }}"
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
