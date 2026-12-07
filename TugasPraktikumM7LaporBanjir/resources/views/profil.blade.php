@extends("layouts.app")

@section("title", "Profil Petugas")
@section("heading", "Profil Petugas")

@section("content")
<div class="panel" style="max-width: 560px;">
    <div class="panel-heading">
        <div class="heading-icon">👤</div>
        <div>
            <h1>Profil Petugas</h1>
            <p>Data akun petugas yang sedang login</p>
        </div>
    </div>

    <div class="summary-row"><span>Nama</span><strong>{{ Auth::user()->name }}</strong></div>
    <div class="summary-row"><span>Email</span><strong>{{ Auth::user()->email }}</strong></div>
    <div class="summary-row">
        <span>Akun dibuat</span>
        <strong>{{ Auth::user()->created_at->format("d/m/Y H:i") }} ({{ Auth::user()->created_at->diffForHumans() }})</strong>
    </div>
</div>
@endsection
