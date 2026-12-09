<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen pemasok / supplier obat (khusus Pemilik).
 */
class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::withCount('medicines')
            ->orderBy('nama_pemasok')
            ->paginate(10);

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        return view('suppliers.create', ['supplier' => new Supplier()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_pemasok' => ['required', 'string', 'max:20', 'unique:suppliers,kode_pemasok'],
            'nama_pemasok' => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
        ], $this->messages());

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Pemasok berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'kode_pemasok' => ['required', 'string', 'max:20', Rule::unique('suppliers', 'kode_pemasok')->ignore($supplier->id)],
            'nama_pemasok' => ['required', 'string', 'max:150'],
            'kontak_person' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
        ], $this->messages());

        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Pemasok berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        // Relasi medicines memakai nullOnDelete, sehingga aman dihapus.
        $nama = $supplier->nama_pemasok;
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Pemasok "'.$nama.'" berhasil dihapus.');
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'kode_pemasok.required' => 'Kode pemasok wajib diisi.',
            'kode_pemasok.max' => 'Kode pemasok maksimal 20 karakter.',
            'kode_pemasok.unique' => 'Kode pemasok sudah digunakan.',
            'nama_pemasok.required' => 'Nama pemasok wajib diisi.',
            'nama_pemasok.max' => 'Nama pemasok maksimal 150 karakter.',
            'kontak_person.max' => 'Nama kontak person maksimal 100 karakter.',
            'telepon.max' => 'Telepon maksimal 30 karakter.',
        ];
    }
}
