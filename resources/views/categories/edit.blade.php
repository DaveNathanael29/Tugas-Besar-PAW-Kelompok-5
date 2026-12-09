@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
    <x-page-header title="Ubah Kategori" :subtitle="'Perbarui kategori '.$category->nama_kategori.'.'">
        <a href="{{ route('categories.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('categories.update', $category) }}" class="card p-6">
        @csrf
        @method('PUT')
        @include('categories._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('categories.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
