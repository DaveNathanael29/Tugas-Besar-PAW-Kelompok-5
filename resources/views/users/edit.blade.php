@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
    <x-page-header title="Ubah Pengguna" :subtitle="'Perbarui akun '.$user->name.'.'">
        <a href="{{ route('users.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('users.update', $user) }}" class="card p-6">
        @csrf
        @method('PUT')
        @include('users._form')

        <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-5">
            <a href="{{ route('users.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
