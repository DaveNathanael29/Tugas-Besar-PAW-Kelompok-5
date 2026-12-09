<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen kategori obat (khusus Pemilik).
 */
class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('medicines')
            ->orderBy('nama_kategori')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create', ['category' => new Category()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:categories,nama_kategori'],
            'slug' => ['required', 'string', 'max:120', 'unique:categories,slug'],
            'deskripsi' => ['nullable', 'string'],
        ], $this->messages());

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('categories', 'nama_kategori')->ignore($category->id)],
            'slug' => ['required', 'string', 'max:120', Rule::unique('categories', 'slug')->ignore($category->id)],
            'deskripsi' => ['nullable', 'string'],
        ], $this->messages());

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->medicines()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori "'.$category->nama_kategori.'" tidak dapat dihapus karena masih dipakai oleh '.$category->medicines()->count().' obat.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.max' => 'Slug maksimal 120 karakter.',
            'slug.unique' => 'Slug sudah digunakan.',
        ];
    }
}
