@extends('layouts.app')

@section('title', 'Edit Laporan')
@section('heading', 'Edit Laporan')

@section('content')
<div class="panel">
    <div class="panel-heading">
        <div class="heading-icon">✏️</div>
        <div>
            <h1>Edit Laporan #{{ $laporan->id }}</h1>
            <p>Perbarui data, ganti foto, atau ubah status penanganan</p>
        </div>
    </div>

    @if ($errors->any())
        <x-alert type="danger" title="Data belum valid">
            Periksa kembali isian form, pesan galat tampil di bawah masing-masing kolom.
        </x-alert>
    @endif

    <form action="{{ route('laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div>
                <label for="nama_pelapor">Nama Pelapor</label>
                <input type="text" id="nama_pelapor" name="nama_pelapor" value="{{ old('nama_pelapor', $laporan->nama_pelapor) }}" class="@error('nama_pelapor') is-invalid @enderror">
                @error('nama_pelapor') <div class="field-error">{{ $message }}</div> @enderror

                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $laporan->no_hp) }}" class="@error('no_hp') is-invalid @enderror">
                @error('no_hp') <div class="field-error">{{ $message }}</div> @enderror

                <label for="kecamatan">Kecamatan</label>
                <select id="kecamatan" name="kecamatan" class="@error('kecamatan') is-invalid @enderror">
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach ($daftarKecamatan as $kec)
                        <option value="{{ $kec }}" @selected(old('kecamatan', $laporan->kecamatan) === $kec)>{{ $kec }}</option>
                    @endforeach
                </select>
                @error('kecamatan') <div class="field-error">{{ $message }}</div> @enderror

                <label for="lokasi">Lokasi (Desa/Kelurahan, jalan, RT/RW)</label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $laporan->lokasi) }}" class="@error('lokasi') is-invalid @enderror">
                @error('lokasi') <div class="field-error">{{ $message }}</div> @enderror

                <label for="tinggi_air">Tinggi Air (cm)</label>
                <input type="number" id="tinggi_air" name="tinggi_air" value="{{ old('tinggi_air', $laporan->tinggi_air) }}" min="0" max="500" step="1" class="@error('tinggi_air') is-invalid @enderror">
                @error('tinggi_air') <div class="field-error">{{ $message }}</div> @enderror

                <label for="tanggal_kejadian">Tanggal Kejadian</label>
                <input type="date" id="tanggal_kejadian" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', $laporan->tanggal_kejadian->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="@error('tanggal_kejadian') is-invalid @enderror">
                @error('tanggal_kejadian') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="status">Status Penanganan</label>
                <select id="status" name="status" class="@error('status') is-invalid @enderror">
                    @foreach ($daftarStatus as $st)
                        <option value="{{ $st }}" @selected(old('status', $laporan->status) === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                @error('status') <div class="field-error">{{ $message }}</div> @enderror

                <label for="keterangan">Keterangan (opsional)</label>
                <textarea id="keterangan" name="keterangan" rows="3" class="@error('keterangan') is-invalid @enderror">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                @error('keterangan') <div class="field-error">{{ $message }}</div> @enderror

                <label>Foto Saat Ini</label>
                @if ($laporan->foto)
                    <img class="foto-besar" style="max-height:180px;" src="{{ $laporan->foto_url }}" alt="Foto saat ini">
                @else
                    <p class="hint">Belum ada foto.</p>
                @endif

                <label for="foto">Ganti Foto (jpg, jpeg, png - maks. 2 MB)</label>
                <input type="file" id="foto" name="foto" accept="image/png,image/jpeg" class="@error('foto') is-invalid @enderror">
                <small class="hint">Kosongkan jika tidak ingin mengganti foto. Foto lama otomatis dihapus dari storage jika diganti.</small>
                @error('foto') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="aksi" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
