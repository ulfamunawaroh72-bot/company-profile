
@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page_title', 'Form Tambah Proyek Portofolio Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-8">

    <form action="{{ route('admin.portfolios.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf

        <div>
            <label for="category_id" class="block mb-1 font-medium text-sm">
                Kategori Proyek *
            </label>
            <select id="category_id" name="category_id" required
                    class="w-full border border-slate-300 p-2 rounded-lg">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title" class="block mb-1 font-medium text-sm">
                Judul Proyek *
            </label>
            <input type="text" id="title" name="title"
                   value="{{ old('title') }}" required
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="client_name" class="block mb-1 font-medium text-sm">
                Nama Klien / Instansi *
            </label>
            <input type="text" id="client_name" name="client_name"
                   value="{{ old('client_name') }}" required
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('client_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="thumbnail" class="block mb-1 font-medium text-sm">
                Unggah Thumbnail Proyek *
            </label>
            <input type="file" id="thumbnail" name="thumbnail"
                   accept="image/png,image/jpeg,image/jpg,image/webp"
                   required
                   class="w-full border border-slate-300 p-2 rounded-lg">

            <p class="text-gray-500 text-xs mt-1">
                Format JPG, JPEG, PNG, WebP. Maksimal 2 MB.
            </p>

            <img id="thumbnail-preview"
                 src=""
                 alt="Preview Thumbnail"
                 class="hidden mt-3 w-40 rounded-lg border border-slate-200">

            @error('thumbnail')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="project_date" class="block mb-1 font-medium text-sm">
                Tanggal Proyek *
            </label>
            <input type="date" id="project_date" name="project_date"
                   value="{{ old('project_date') }}" required
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('project_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="project_url" class="block mb-1 font-medium text-sm">
                Tautan URL Publik (Opsional)
            </label>
            <input type="url" id="project_url" name="project_url"
                   value="{{ old('project_url') }}"
                   placeholder="https://contoh.com"
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('project_url')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block mb-1 font-medium text-sm">
                Deskripsi Proyek *
            </label>
            <textarea id="description" name="description"
                      rows="4" required
                      class="w-full border border-slate-300 p-2 rounded-lg">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_featured" name="is_featured"
                   value="1" {{ old('is_featured') ? 'checked' : '' }}
                   class="rounded border-slate-300">
            <label for="is_featured" class="text-sm font-medium">
                Jadikan proyek unggulan
            </label>
        </div>

        <div class="flex gap-3 pt-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                Simpan Portofolio
            </button>

            <a href="{{ route('admin.portfolios.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
    document.getElementById('thumbnail').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('thumbnail-preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
        }
    });
</script>
@endsection
