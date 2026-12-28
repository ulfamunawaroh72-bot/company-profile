<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::with('category')->latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $categories = Category::all();

        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'icon' => 'nullable|string|max:50',
            'description' => 'required|string',
        ], [
            'category_id.required' => 'Silakan pilih kategori layanan.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'title.required' => 'Judul layanan wajib diisi.',
            'description.required' => 'Deskripsi layanan wajib diisi.',
        ]);

        $validated['slug'] = Str::slug($request->title);

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        $categories = Category::all();

        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'icon' => 'nullable|string|max:50',
            'description' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($request->title);

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
