@extends('layouts.app')

@section('title', 'Form Pelaporan')
@section('heading', 'Form Pelaporan Banjir')

@section('content')
<div class="panel">
    <div class="form-grid">
        <div>
            <div class="panel-heading">
                <div class="heading-icon">📝</div>
                <div>
                    <h1>Form Pelaporan Banjir</h1>
                    <p>Laporkan kejadian banjir di wilayah Anda</p>
                </div>
            </div>

            <x-alert type="info" title="Informasi Pelaporan">
                Pastikan data yang Anda isi sudah benar. Lampirkan foto kondisi banjir sebagai bukti agar petugas dapat menindaklanjuti laporan Anda dengan cepat.
            </x-alert>

            <div class="illustration">
                <div class="big-icon">🏘️</div>
                <h3>Bersama Hadapi Banjir</h3>
                <p>Laporkan kondisi banjir di sekitar Anda agar informasi dapat digunakan sebagai data awal penanganan oleh petugas terkait.</p>
            </div>
        </div>

        <div>
            @if ($errors->any())
                <x-alert type="danger" title="Data belum valid">
                    Periksa kembali isian form, pesan galat tampil di bawah masing-masing kolom.
                </x-alert>
            @endif

            <form action="{{ route('lapor.kirim') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label for="nama_pelapor">Nama Pelapor</label>
                <input type="text" id="nama_pelapor" name="nama_pelapor" value="{{ old('nama_pelapor') }}" placeholder="Masukkan nama Anda" class="@error('nama_pelapor') is-invalid @enderror">
                @error('nama_pelapor') <div class="field-error">{{ $message }}</div> @enderror

                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" class="@error('no_hp') is-invalid @enderror">
                @error('no_hp') <div class="field-error">{{ $message }}</div> @enderror

                <label for="kecamatan">Kecamatan</label>
                <select id="kecamatan" name="kecamatan" class="@error('kecamatan') is-invalid @enderror">
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach ($daftarKecamatan as $kec)
                        <option value="{{ $kec }}" @selected(old('kecamatan') === $kec)>{{ $kec }}</option>
                    @endforeach
                </select>
                @error('kecamatan') <div class="field-error">{{ $message }}</div> @enderror

                <label for="lokasi">Lokasi (Desa/Kelurahan, jalan, RT/RW)</label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Desa Citeureup, Jl. Raya No. 10 RT 02/RW 05" class="@error('lokasi') is-invalid @enderror">
                @error('lokasi') <div class="field-error">{{ $message }}</div> @enderror

                <label for="tinggi_air">Tinggi Air (cm)</label>
                <input type="number" id="tinggi_air" name="tinggi_air" value="{{ old('tinggi_air') }}" min="0" max="500" step="1" placeholder="Contoh: 45" class="@error('tinggi_air') is-invalid @enderror">
                <small class="hint">Contoh: 45 untuk air setinggi 45 cm (bilangan bulat).</small>
                @error('tinggi_air') <div class="field-error">{{ $message }}</div> @enderror

                <label for="tanggal_kejadian">Tanggal Kejadian</label>
                <input type="date" id="tanggal_kejadian" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="@error('tanggal_kejadian') is-invalid @enderror">
                @error('tanggal_kejadian') <div class="field-error">{{ $message }}</div> @enderror

                <label for="keterangan">Keterangan (opsional)</label>
                <textarea id="keterangan" name="keterangan" rows="3" placeholder="Ceritakan kondisi di lokasi" class="@error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                @error('keterangan') <div class="field-error">{{ $message }}</div> @enderror

                <label for="foto">Foto Kondisi Banjir (jpg, jpeg, png - maks. 2 MB)</label>
                <input type="file" id="foto" name="foto" accept="image/png,image/jpeg" class="@error('foto') is-invalid @enderror">
                @error('foto') <div class="field-error">{{ $message }}</div> @enderror

                <button type="submit" class="btn btn-primary btn-block">➤ Kirim Laporan</button>
            </form>
        </div>
    </div>
</div>
@endsection
