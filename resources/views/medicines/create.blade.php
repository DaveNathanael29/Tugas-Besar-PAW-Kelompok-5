@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
    <x-page-header title="Tambah Obat" subtitle="Lengkapi data obat baru. Kolom bertanda * wajib diisi.">
        <a href="{{ route('medicines.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('medicines.store') }}" class="card p-6">
        @csrf
        @include('medicines._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('medicines.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Obat</button>
        </div>
    </form>
@endsection
