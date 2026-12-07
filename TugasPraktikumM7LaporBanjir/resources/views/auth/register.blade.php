@extends("layouts.app")

@section("title", "Register Petugas")
@section("heading", "Register Petugas")

@section("content")
<div class="panel" style="max-width: 460px;">
    <div class="panel-heading">
        <div class="heading-icon">🧑‍💼</div>
        <div>
            <h1>Register Petugas</h1>
            <p>Buat akun untuk mengakses daftar laporan</p>
        </div>
    </div>

    @if ($errors->any())
        <x-alert type="danger" title="Data belum valid">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </x-alert>
    @endif

    <form action="{{ route("register") }}" method="POST">
        @csrf

        <label for="name">Nama</label>
        <input type="text" id="name" name="name" value="{{ old("name") }}" placeholder="Nama lengkap petugas" required autofocus>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old("email") }}" placeholder="petugas@contoh.go.id" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">

        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>

    <p class="hint" style="margin-top: 14px; text-align: center;">
        Sudah punya akun? <a href="{{ route("login") }}" style="color:#1a6ee8;font-weight:600;">Login</a>
    </p>
</div>
@endsection
