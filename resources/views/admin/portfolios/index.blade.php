
@extends('layouts.admin')

@section('title', 'Data Portofolio')
@section('page_title', 'Manajemen Portofolio')

@section('content')

<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold">Daftar Portofolio</h2>

        <a href="{{ route('admin.portfolios.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Tambah Portofolio
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border p-3">No</th>
                    <th class="border p-3">Thumbnail</th>
                    <th class="border p-3">Judul Proyek</th>
                    <th class="border p-3">Kategori</th>
                    <th class="border p-3">Klien</th>
                    <th class="border p-3">Tanggal Proyek</th>
                    <th class="border p-3">Unggulan</th>
                    <th class="border p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($portfolios as $portfolio)
                    <tr>
                        <td class="border p-3">
                            {{ $loop->iteration + ($portfolios->currentPage() - 1) * $portfolios->perPage() }}
                        </td>

                        <td class="border p-3">
                            @if($portfolio->thumbnail)
                                <img src="{{ asset('storage/' . $portfolio->thumbnail) }}"
                                     alt="{{ $portfolio->title }}"
                                     class="w-20 h-14 object-cover rounded">
                            @else
                                <span class="text-gray-400 text-sm">Tidak ada gambar</span>
                            @endif
                        </td>

                        <td class="border p-3">
                            <div class="font-medium">
                                {{ $portfolio->title }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $portfolio->slug }}
                            </div>
                        </td>

                        <td class="border p-3">
                            {{ $portfolio->category->name ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $portfolio->client_name }}
                        </td>

                        <td class="border p-3">
                            {{ $portfolio->project_date?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td class="border p-3">
                            @if($portfolio->is_featured)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                                    Unggulan
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs">
                                    Biasa
                                </span>
                            @endif
                        </td>

                        <td class="border p-3">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('admin.portfolios.destroy', $portfolio->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="border p-4 text-center text-gray-500">
                            Belum ada data portofolio.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $portfolios->links() }}
    </div>

</div>

@endsection
