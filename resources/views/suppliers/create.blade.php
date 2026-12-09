@extends('layouts.app')

@section('title', 'Tambah Pemasok')

@section('content')
    <x-page-header title="Tambah Pemasok" subtitle="Lengkapi data pemasok obat.">
        <a href="{{ route('suppliers.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('suppliers.store') }}" class="card p-6">
        @csrf
        @include('suppliers._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('suppliers.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Pemasok</button>
        </div>
    </form>
@endsection
