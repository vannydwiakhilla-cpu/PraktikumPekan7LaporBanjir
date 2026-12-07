<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $daftarLaporan = Laporan::orderByDesc('tanggal_kejadian')
            ->orderByDesc('id')
            ->paginate(5);

        return view('laporan.daftar', compact('daftarLaporan'));
    }

    public function show(Laporan $laporan)
    {
        return view('laporan.show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        return view('laporan.edit', [
            'laporan'         => $laporan,
            'daftarKecamatan' => LaporanBanjirController::KECAMATAN,
            'daftarStatus'    => Laporan::STATUS,
        ]);
    }

    public function update(LaporanRequest $request, Laporan $laporan)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('laporan', 'public');

            if ($laporan->foto) {
                Storage::disk('public')->delete($laporan->foto);
            }
            $data['foto'] = $fotoBaru;
        } else {
            unset($data['foto']);
        }

        $laporan->update($data);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
