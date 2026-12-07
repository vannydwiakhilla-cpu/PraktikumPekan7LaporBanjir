<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;

class LaporanBanjirController extends Controller
{
    public const KECAMATAN = [
        'Baleendah', 'Banjaran', 'Bojongsoang', 'Cileunyi', 'Ciparay',
        'Dayeuhkolot', 'Katapang', 'Majalaya', 'Pameungpeuk', 'Rancaekek',
    ];

    public function form()
    {
        return view('laporan.form', ['daftarKecamatan' => self::KECAMATAN]);
    }

    public function kirim(LaporanRequest $request)
    {
        $data = $request->validated();
        $data['foto']   = $request->file('foto')->store('laporan', 'public');
        $data['status'] = 'Menunggu';

        $laporan = Laporan::create($data);

        return redirect()->route('lapor.konfirmasi')
            ->with('laporan_id', $laporan->id)
            ->with('success', 'Laporan banjir berhasil dikirim.');
    }

    public function konfirmasi()
    {
        $id = session('laporan_id');

        if (!$id) {
            return redirect()->route('lapor.form');
        }

        return view('laporan.konfirmasi', ['laporan' => Laporan::findOrFail($id)]);
    }

    public function tentang()
    {
        return view('laporan.tentang');
    }
}
