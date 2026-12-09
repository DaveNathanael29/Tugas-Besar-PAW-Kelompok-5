@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <x-page-header title="Tambah Kategori" subtitle="Buat kategori baru untuk mengelompokkan obat.">
        <a href="{{ route('categories.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('categories.store') }}" class="card p-6">
        @csrf
        @include('categories._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('categories.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Kategori</button>
        </div>
    </form>
@endsection
