@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <x-page-header title="Tambah Pengguna" subtitle="Buat akun Pemilik atau Staf baru.">
        <a href="{{ route('users.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('users.store') }}" class="card p-6">
        @csrf
        @include('users._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('users.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Pengguna</button>
        </div>
    </form>
@endsection
