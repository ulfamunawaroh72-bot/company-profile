
@extends('layouts.admin')

@section('title', 'Edit Portofolio')
@section('page_title', 'Edit Data Portofolio')

@section('content')

<div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-8">

    <form action="{{ route('admin.portfolios.update', $portfolio->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label for="category_id" class="block mb-1 font-medium text-sm">
                Kategori Proyek *
            </label>
            <select name="category_id" id="category_id" required
                    class="w-full border border-slate-300 p-2 rounded-lg">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('category_id', $portfolio->category_id) == $cat->id ? 'selected' : '' }}>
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
            <input type="text" name="title" id="title"
                   value="{{ old('title', $portfolio->title) }}"
                   required
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="client_name" class="block mb-1 font-medium text-sm">
                Nama Klien / Instansi *
            </label>
            <input type="text" name="client_name" id="client_name"
                   value="{{ old('client_name', $portfolio->client_name) }}"
                   required
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('client_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-2 font-medium text-sm">
                Thumbnail Saat Ini
            </label>

            <div class="mb-3">
                <img id="current-thumbnail"
                     src="{{ asset('storage/' . $portfolio->thumbnail) }}"
                     alt="{{ $portfolio->title }}"
                     class="w-40 rounded-lg border border-slate-200">
            </div>

            <label for="thumbnail" class="block mb-1 font-medium text-sm">
                Ganti Thumbnail (Opsional)
            </label>
            <input type="file" name="thumbnail" id="thumbnail"
                   accept="image/png,image/jpeg,image/jpg,image/webp"
                   class="w-full border border-slate-300 p-2 rounded-lg">

            <p class="text-gray-500 text-xs mt-1">
                Kosongkan jika tidak ingin mengganti gambar.
                Format JPG, JPEG, PNG, WebP. Maksimal 2 MB.
            </p>

            <img id="thumbnail-preview"
                 src=""
                 alt="Preview Thumbnail Baru"
                 class="hidden mt-3 w-40 rounded-lg border border-slate-200">

            @error('thumbnail')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="project_date" class="block mb-1 font-medium text-sm">
                Tanggal Proyek *
            </label>
            <input type="date" name="project_date" id="project_date"
                   value="{{ old('project_date', $portfolio->project_date?->format('Y-m-d')) }}"
                   required
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('project_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="project_url" class="block mb-1 font-medium text-sm">
                Tautan URL Publik (Opsional)
            </label>
            <input type="url" name="project_url" id="project_url"
                   value="{{ old('project_url', $portfolio->project_url) }}"
                   class="w-full border border-slate-300 p-2 rounded-lg">
            @error('project_url')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block mb-1 font-medium text-sm">
                Deskripsi Proyek *
            </label>
            <textarea name="description" id="description"
                      rows="4" required
                      class="w-full border border-slate-300 p-2 rounded-lg">{{ old('description', $portfolio->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_featured" name="is_featured"
                   value="1"
                   {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}
                   class="rounded border-slate-300">
            <label for="is_featured" class="text-sm font-medium">
                Jadikan proyek unggulan
            </label>
        </div>

        <div class="flex gap-3 pt-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                Update Portofolio
            </button>

            <a href="{{ route('admin.portfolios.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
    const thumbnailInput = document.getElementById('thumbnail');
    const thumbnailPreview = document.getElementById('thumbnail-preview');
    const currentThumbnail = document.getElementById('current-thumbnail');

    let previewUrl = null;

    thumbnailInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);

            thumbnailPreview.src = previewUrl;
            thumbnailPreview.classList.remove('hidden');

            currentThumbnail.classList.add('hidden');
        } else {
            thumbnailPreview.src = '';
            thumbnailPreview.classList.add('hidden');

            currentThumbnail.classList.remove('hidden');
        }
    });
</script>

@endsection
