@extends('layouts.app')

@section('title', 'Daftar Laporan')
@section('heading', 'Daftar Laporan Banjir')

@section('content')
<div class="panel panel-wide">
    <div class="panel-heading">
        <div class="heading-icon">📄</div>
        <div>
            <h1>Daftar Laporan Banjir</h1>
            <p>Laporan yang masuk dari warga Kabupaten Bandung (terbaru di atas)</p>
        </div>
    </div>

    <div class="toolbar">
        <div class="legend" style="margin-bottom:0;">
            <span class="badge badge-waspada">WASPADA &lt; 30 cm</span>
            <span class="badge badge-siaga">SIAGA 30–70 cm</span>
            <span class="badge badge-awas">AWAS &gt; 70 cm</span>
        </div>
        <a href="{{ route('lapor.form') }}" class="btn btn-primary btn-sm">+ Laporan Baru (Form Warga)</a>
    </div>

    <div class="table-wrap">
        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Tinggi Air</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarLaporan as $laporan)
                    <tr>
                        <td>{{ $daftarLaporan->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($laporan->foto)
                                <a href="{{ $laporan->foto_url }}" target="_blank">
                                    <img class="thumb" src="{{ $laporan->foto_url }}" alt="Foto laporan {{ $laporan->nama_pelapor }}">
                                </a>
                            @else
                                <div class="thumb-kosong">Tidak ada foto</div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $laporan->nama_pelapor }}</strong><br>
                            <small class="hint">{{ $laporan->no_hp ?? '-' }}</small>
                        </td>
                        <td>{{ $laporan->lokasi }}, Kec. {{ $laporan->kecamatan }}</td>
                        <td>
                            <strong>{{ $laporan->tinggi_air }} cm</strong><br>
                            @if ($laporan->tinggi_air < 30)
                                <span class="badge badge-waspada">WASPADA</span>
                            @elseif ($laporan->tinggi_air <= 70)
                                <span class="badge badge-siaga">SIAGA</span>
                            @else
                                <span class="badge badge-awas">AWAS</span>
                            @endif
                        </td>
                        <td>{{ $laporan->tanggal_kejadian->format('d/m/Y') }}</td>
                        <td>@include('partials.status-penanganan', ['status' => $laporan->status])</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('laporan.show', $laporan) }}" class="btn btn-sm btn-info">Lihat</a>
                                <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('laporan.destroy', $laporan) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus laporan ini beserta fotonya?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:22px;">Belum ada laporan banjir yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarLaporan->links() }}

    <p class="hint" style="margin-top: 16px;">Total laporan: {{ $daftarLaporan->total() }}</p>
</div>
@endsection
