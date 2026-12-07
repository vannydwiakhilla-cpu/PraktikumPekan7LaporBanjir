<?php

namespace App\Http\Requests;

use App\Http\Controllers\LaporanBanjirController;
use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nama_pelapor'     => 'required|string|max:100',
            'no_hp'            => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
            'lokasi'           => 'required|string|max:150',
            'kecamatan'        => 'required|in:' . implode(',', LaporanBanjirController::KECAMATAN),
            'tinggi_air'       => 'required|integer|min:0|max:500',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'keterangan'       => 'nullable|string|max:1000',
        ];

        if ($this->isMethod('POST')) {
            $rules['foto'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        } else {
            $rules['foto']   = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
            $rules['status'] = 'required|in:' . implode(',', Laporan::STATUS);
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'required'        => ':attribute wajib diisi.',
            'string'          => ':attribute harus berupa teks.',
            'integer'         => ':attribute harus berupa bilangan bulat.',
            'date'            => ':attribute harus berupa tanggal yang valid.',
            'min'             => ':attribute tidak boleh kurang dari :min.',
            'in'              => ':attribute yang dipilih tidak valid.',
            'regex'           => 'Format :attribute tidak valid (hanya angka, 8-15 digit).',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
            'tinggi_air.max'  => ':attribute maksimal :max cm.',
            'foto.image'      => ':attribute harus berupa gambar.',
            'foto.mimes'      => ':attribute harus berformat jpg, jpeg, atau png.',
            'foto.max'        => 'Ukuran :attribute maksimal 2 MB.',
            'foto.uploaded'   => ':attribute gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'max'             => ':attribute terlalu panjang (maksimal :max karakter).',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_pelapor'     => 'Nama pelapor',
            'no_hp'            => 'Nomor HP',
            'lokasi'           => 'Lokasi',
            'kecamatan'        => 'Kecamatan',
            'tinggi_air'       => 'Tinggi air',
            'tanggal_kejadian' => 'Tanggal kejadian',
            'keterangan'       => 'Keterangan',
            'foto'             => 'Foto',
            'status'           => 'Status',
        ];
    }
}
