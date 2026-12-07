@extends('layouts.app')

@section('title', 'Detail Laporan')
@section('heading', 'Detail Laporan')

@section('content')
<div class="panel">
    <div class="panel-heading">
        <div class="heading-icon">🔎</div>
        <div>
            <h1>Detail Laporan #{{ $laporan->id }}</h1>
            <p>Dikirim {{ $laporan->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="detail-grid">
        <div>
            <div class="summary-row"><span>Nama Pelapor</span><strong>{{ $laporan->nama_pelapor }}</strong></div>
            <div class="summary-row"><span>Nomor HP</span><strong>{{ $laporan->no_hp ?? '-' }}</strong></div>
            <div class="summary-row"><span>Kecamatan</span><strong>{{ $laporan->kecamatan }}</strong></div>
            <div class="summary-row"><span>Lokasi</span><strong>{{ $laporan->lokasi }}</strong></div>
            <div class="summary-row"><span>Tinggi Air</span><strong>{{ $laporan->tinggi_air }} cm</strong></div>
            <div class="summary-row"><span>Tanggal Kejadian</span><strong>{{ $laporan->tanggal_kejadian->format('d/m/Y') }}</strong></div>
            <div class="summary-row"><span>Status Penanganan</span>@include('partials.status-penanganan', ['status' => $laporan->status])</div>
            <div class="summary-row" style="display:block;">
                <span>Keterangan</span>
                <p style="margin-top:6px;">{{ $laporan->keterangan ?: '-' }}</p>
            </div>

            <div style="margin-top:12px;">
                @include('partials.status-badge', ['tinggi' => $laporan->tinggi_air])
            </div>
        </div>

        <div>
            <h3 style="font-size:14px;margin-bottom:10px;">📷 Foto Bukti</h3>
            @if ($laporan->foto)
                <a href="{{ $laporan->foto_url }}" target="_blank">
                    <img class="foto-besar" src="{{ $laporan->foto_url }}" alt="Foto laporan {{ $laporan->nama_pelapor }}">
                </a>
                <p class="hint" style="margin-top:6px;">Klik gambar untuk membuka ukuran penuh.</p>
            @else
                <x-alert type="info">Laporan ini tidak memiliki foto.</x-alert>
            @endif
        </div>
    </div>

    <div class="aksi" style="margin-top:20px;">
        <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('laporan.destroy', $laporan) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus laporan ini beserta fotonya?')">Hapus</button>
        </form>
        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
