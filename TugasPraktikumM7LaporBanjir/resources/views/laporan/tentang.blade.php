@extends('layouts.app')

@section('title', 'Tentang Aplikasi')
@section('heading', 'Tentang Aplikasi')

@section('content')
<div class="panel" style="max-width: 720px;">
    <div class="panel-heading">
        <div class="heading-icon">ⓘ</div>
        <div>
            <h1>Tentang LaporBanjir</h1>
            <p>Aplikasi pelaporan banjir untuk BPBD Kabupaten Bandung</p>
        </div>
    </div>

    <p style="font-size:13px;line-height:1.8;">
        LaporBanjir memudahkan warga menyampaikan kejadian banjir beserta <strong>foto kondisi di lokasi</strong>
        sebagai bukti. Petugas BPBD yang sudah login dapat melihat seluruh laporan, memperbarui status penanganan
        (Menunggu, Diproses, Selesai), mengganti foto, dan menghapus laporan palsu.
    </p>

    <div class="summary-row"><span>Framework</span><strong>Laravel {{ app()->version() }}</strong></div>
    <div class="summary-row"><span>Otentikasi</span><strong>Manual (tanpa Breeze) + middleware auth</strong></div>
    <div class="summary-row"><span>Penyimpanan foto</span><strong>storage/app/public/laporan</strong></div>
</div>
@endsection
