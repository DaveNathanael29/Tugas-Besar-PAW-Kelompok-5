<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Katalog publik obat bebas / bebas terbatas (tanpa login).
 */
class PublicCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $medicines = Medicine::query()
            ->with('category')
            ->publicCatalog()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('nama_obat', 'like', $term)
                        ->orWhere('kode_obat', 'like', $term);
                });
            })
            ->when($request->filled('kategori'), fn ($query) => $query->where('category_id', $request->integer('kategori')))
            ->orderBy('nama_obat')
            ->get();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('catalog.index', compact('medicines', 'categories'));
    }

    public function show(Medicine $medicine): View
    {
        $medicine = Medicine::query()
            ->with('category')
            ->publicCatalog()
            ->findOrFail($medicine->getKey());

        return view('catalog.show', compact('medicine'));
    }
}
