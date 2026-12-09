@extends('layouts.app')

@section('title', 'Ubah Pemasok')

@section('content')
    <x-page-header title="Ubah Pemasok" :subtitle="'Perbarui data '.$supplier->nama_pemasok.'.'">
        <a href="{{ route('suppliers.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="card p-6">
        @csrf
        @method('PUT')
        @include('suppliers._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('suppliers.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
