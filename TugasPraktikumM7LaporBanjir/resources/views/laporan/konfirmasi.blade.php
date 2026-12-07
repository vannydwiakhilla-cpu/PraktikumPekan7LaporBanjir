@extends('layouts.app')

@section('title', 'Konfirmasi Laporan')
@section('heading', 'Konfirmasi Laporan')

@section('content')
<div class="success-header">
    <div class="success-icon">✓</div>
    <h1>Laporan Berhasil Dikirim!</h1>
    <p>Terima kasih atas laporan Anda. Data Anda telah tersimpan di database dan dapat dilihat kembali kapan saja.</p>
</div>

<div class="panel" style="max-width: 900px; margin: 0 auto;">
    <x-alert type="info" title="Laporan diterima">
        Laporan dari <strong>{{ $laporan->nama_pelapor }}</strong> telah diterima oleh sistem LaporBanjir dan berstatus <strong>{{ $laporan->status }}</strong>.
    </x-alert>

    <div class="summary-grid">
        <div class="summary-section">
            <h3>📋 Ringkasan Laporan</h3>
            <div class="summary-row"><span>Nama Pelapor</span><strong>{{ $laporan->nama_pelapor }}</strong></div>
            <div class="summary-row"><span>Kecamatan</span><strong>{{ $laporan->kecamatan }}</strong></div>
            <div class="summary-row"><span>Lokasi</span><strong>{{ $laporan->lokasi }}</strong></div>
            <div class="summary-row"><span>Tinggi Air</span><strong>{{ $laporan->tinggi_air }} cm</strong></div>
            <div class="summary-row"><span>Tanggal Kejadian</span><strong>{{ $laporan->tanggal_kejadian->format('d/m/Y') }}</strong></div>
            <div class="summary-row"><span>Status Penanganan</span>@include('partials.status-penanganan', ['status' => $laporan->status])</div>
            @if ($laporan->foto)
                <div style="margin-top:12px;">
                    <span class="hint">Foto bukti yang Anda unggah:</span>
                    <img class="foto-besar" style="max-height:200px;margin-top:6px;" src="{{ $laporan->foto_url }}" alt="Foto bukti banjir">
                </div>
            @endif
        </div>

        <div class="summary-section">
            <h3>ⓘ Status Genangan</h3>
            @include('partials.status-badge', ['tinggi' => $laporan->tinggi_air])
        </div>
    </div>

    <x-alert type="info" title="Informasi">
        Laporan Anda sudah tersimpan permanen di database BPBD Kabupaten Bandung.
    </x-alert>
</div>

<div class="actions">
    <a href="{{ route('lapor.form') }}" class="btn btn-primary">📝 Kirim Laporan Lagi</a>
</div>
@endsection
