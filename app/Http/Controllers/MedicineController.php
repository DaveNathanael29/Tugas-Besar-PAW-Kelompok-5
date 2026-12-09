<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen data obat.
 *
 * Pemilik : CRUD penuh.
 * Staf    : lihat daftar/detail + perbarui stok.
 */
class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $medicines = Medicine::query()
            ->with(['category', 'supplier'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('nama_obat', 'like', $term)
                        ->orWhere('kode_obat', 'like', $term);
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('jenis_obat'), fn ($query) => $query->where('jenis_obat', $request->input('jenis_obat')));

        match ($request->input('sort')) {
            'stok_asc' => $medicines->orderBy('stok'),
            'stok_desc' => $medicines->orderByDesc('stok'),
            'ed_asc' => $medicines->orderBy('tanggal_kedaluwarsa'),
            'harga_desc' => $medicines->orderByDesc('harga_jual'),
            default => $medicines->orderBy('nama_obat'),
        };

        $medicines = $medicines->paginate(10)->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('medicines.index', compact('medicines', 'categories'));
    }

    public function create(): View
    {
        return view('medicines.create', [
            'medicine' => new Medicine(),
            'categories' => Category::orderBy('nama_kategori')->get(),
            'suppliers' => Supplier::orderBy('nama_pemasok')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        Medicine::create($validated);

        return redirect()
            ->route('medicines.index')
            ->with('success', 'Data obat "'.$validated['nama_obat'].'" berhasil disimpan.');
    }

    public function show(Medicine $medicine): View
    {
        $medicine->load(['category', 'supplier']);

        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine): View
    {
        return view('medicines.edit', [
            'medicine' => $medicine,
            'categories' => Category::orderBy('nama_kategori')->get(),
            'suppliers' => Supplier::orderBy('nama_pemasok')->get(),
        ]);
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate($this->rules($medicine), $this->messages());

        $medicine->update($validated);

        return redirect()
            ->route('medicines.show', $medicine)
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        if ($medicine->saleItems()->exists()) {
            return redirect()
                ->route('medicines.index')
                ->with('error', 'Obat "'.$medicine->nama_obat.'" tidak dapat dihapus karena sudah dipakai pada transaksi penjualan.');
        }

        $nama = $medicine->nama_obat;
        $medicine->delete();

        return redirect()
            ->route('medicines.index')
            ->with('success', 'Obat "'.$nama.'" berhasil dihapus.');
    }

    public function updateStok(Request $request, Medicine $medicine): RedirectResponse
    {
        $request->validate([
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh minus.',
        ]);

        $medicine->update(['stok' => $request->integer('stok')]);

        return redirect()
            ->route('medicines.show', $medicine)
            ->with('success', 'Stok obat berhasil diperbarui menjadi '.$medicine->stok.'.');
    }

    /**
     * Aturan validasi data obat (dipakai store & update).
     */
    protected function rules(?Medicine $medicine = null): array
    {
        return [
            'kode_obat' => ['required', 'string', 'max:30', Rule::unique('medicines', 'kode_obat')->ignore($medicine?->id)],
            'nama_obat' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'jenis_obat' => ['required', Rule::in([
                Medicine::JENIS_BEBAS,
                Medicine::JENIS_BEBAS_TERBATAS,
                Medicine::JENIS_KERAS,
            ])],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'tanggal_kedaluwarsa' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.max' => 'Kode obat maksimal 30 karakter.',
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 150 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'supplier_id.exists' => 'Pemasok yang dipilih tidak valid.',
            'jenis_obat.required' => 'Jenis obat wajib dipilih.',
            'jenis_obat.in' => 'Jenis obat tidak valid.',
            'satuan.required' => 'Satuan wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.integer' => 'Harga beli harus berupa angka.',
            'harga_beli.min' => 'Harga beli tidak boleh minus.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.integer' => 'Harga jual harus berupa angka.',
            'harga_jual.min' => 'Harga jual tidak boleh minus.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh minus.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.integer' => 'Stok minimum harus berupa angka.',
            'stok_minimum.min' => 'Stok minimum tidak boleh minus.',
            'tanggal_kedaluwarsa.required' => 'Tanggal kedaluwarsa wajib diisi.',
            'tanggal_kedaluwarsa.date' => 'Tanggal kedaluwarsa tidak valid.',
        ];
    }
}
