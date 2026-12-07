@extends("layouts.app")

@section("title", "Login Petugas")
@section("heading", "Login Petugas")

@section("content")
<div class="panel" style="max-width: 460px;">
    <div class="panel-heading">
        <div class="heading-icon">🔐</div>
        <div>
            <h1>Login Petugas</h1>
            <p>Masuk untuk mengelola laporan banjir</p>
        </div>
    </div>

    @if ($errors->any())
        <x-alert type="danger" title="Login gagal">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </x-alert>
    @endif

    <form action="{{ route("login") }}" method="POST">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old("email") }}" placeholder="petugas@contoh.go.id" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">

        <label class="check"><input type="checkbox" name="remember" value="1"> Remember Me</label>

        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <p class="hint" style="margin-top: 14px; text-align: center;">
        Belum punya akun? <a href="{{ route("register") }}" style="color:#1a6ee8;font-weight:600;">Register</a>
    </p>
</div>
@endsection
