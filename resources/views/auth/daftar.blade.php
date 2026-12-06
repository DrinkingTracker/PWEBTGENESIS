@extends('layouts.auth')
@section('title', 'Daftar')
@section('judul-sambutan')
    Satu Pohon,<br>Satu <span>Kehidupan</span>
@endsection

@section('content')
<form class="AuthForm" method="POST" action="{{ route('daftar.submit') }}">
    @csrf
    <div class="AuthForm-heading">
        <h2>Buat Akun Donatur</h2>
        <p>Daftar untuk mulai berdonasi pohon</p>
    </div>

    @if ($errors->any())
        <p class="AuthForm-error">{{ $errors->first() }}</p>
    @endif

    <label class="InputIkon">
        <x-icon name="login/person" />
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
    </label>

    <label class="InputIkon">
        <x-icon name="login/mail" />
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    </label>

    <label class="InputIkon">
        <x-icon name="umum/navbar-pengguna/person" />
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="No. HP (opsional)">
    </label>

    <label class="InputIkon">
        <x-icon name="login/lock" />
        <input type="password" name="password" placeholder="Password (min. 8 karakter)" required>
        <button class="InputIkon-mata" type="button" data-toggle-password title="Tampilkan password">
            <x-icon name="login/visibility_off" />
        </button>
    </label>

    <label class="InputIkon">
        <x-icon name="login/lock" />
        <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
    </label>

    <button class="Button Button--penuh" type="submit">
        Daftar
        <x-icon name="login/arrow_forward" />
    </button>

    <p class="AuthForm-bawah">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk<x-icon name="login/arrow_forward" /></a>
    </p>
</form>
@endsection
