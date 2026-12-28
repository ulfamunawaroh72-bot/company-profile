<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortfolioRequest;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::with('category')
            ->latest()
            ->paginate(8);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.portfolios.create', compact('categories'));
    }

    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['title'])
            .'-'.Str::lower(Str::random(4));

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('portfolios', 'public');
        }

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(
        StorePortfolioRequest $request,
        Portfolio $portfolio
    ): RedirectResponse {
        $validated = $request->validated();

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if (
                $portfolio->thumbnail &&
                Storage::disk('public')->exists($portfolio->thumbnail)
            ) {
                Storage::disk('public')->delete($portfolio->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('portfolios', 'public');
        }

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if (
            $portfolio->thumbnail &&
            Storage::disk('public')->exists($portfolio->thumbnail)
        ) {
            Storage::disk('public')->delete($portfolio->thumbnail);
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}
