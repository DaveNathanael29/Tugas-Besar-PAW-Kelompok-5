@extends('layouts.app')

@section('title', 'Ubah Obat')

@section('content')
    <x-page-header title="Ubah Obat" :subtitle="'Perbarui data '.$medicine->nama_obat.'.'">
        <a href="{{ route('medicines.show', $medicine) }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('medicines.update', $medicine) }}" class="card p-6">
        @csrf
        @method('PUT')
        @include('medicines._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('medicines.show', $medicine) }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
