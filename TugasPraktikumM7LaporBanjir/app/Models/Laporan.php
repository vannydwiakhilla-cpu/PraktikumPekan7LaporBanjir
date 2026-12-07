<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;
    public const STATUS = ['Menunggu', 'Diproses', 'Selesai'];

    protected $table = 'laporan';
    protected $fillable = [
        'nama_pelapor',
        'no_hp',
        'lokasi',
        'kecamatan',
        'tinggi_air',
        'tanggal_kejadian',
        'keterangan',
        'foto',
        'status',
    ];

    protected $casts = [
        'tanggal_kejadian' => 'date',
    ];
    
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}
