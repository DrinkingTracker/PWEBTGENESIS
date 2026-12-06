@extends('layouts.auth')
@section('title', 'Login')
@section('tanpa-logo', true)
@section('judul-sambutan')
    <a href="{{ route('beranda') }}">TerraGenesis</a>
@endsection
@section('subjudul-sambutan', "Let's terraform the world")

@section('content')
<form class="AuthForm" method="POST" action="{{ route('login.submit') }}">
    @csrf
    <div class="AuthForm-heading">
        <h2>Login</h2>
    </div>

    @if ($errors->any())
        <p class="AuthForm-error">{{ $errors->first() }}</p>
    @endif

    <label class="InputIkon">
        <x-icon name="login/mail" />
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
    </label>

    <label class="InputIkon">
        <x-icon name="login/lock" />
        <input type="password" name="password" placeholder="Password" required>
        <button class="InputIkon-mata" type="button" data-toggle-password title="Tampilkan password">
            <x-icon name="login/visibility_off" />
        </button>
    </label>

    <button class="Button Button--penuh" type="submit">
        <x-icon name="login/login" />
        Masuk
    </button>

    <p class="AuthForm-bawah">
        Belum punya akun?
        <a href="{{ route('daftar') }}">Daftar Sekarang <x-icon name="login/arrow_forward" /></a>
    </p>
</form>
@endsection
