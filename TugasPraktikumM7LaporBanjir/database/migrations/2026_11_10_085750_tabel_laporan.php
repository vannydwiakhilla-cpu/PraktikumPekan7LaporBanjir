<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('laporan')) {
            Schema::create('laporan', function (Blueprint $table) {
                $table->id();
                $table->string('nama_pelapor', 100);
                $table->string('no_hp', 15)->nullable();                // disimpan sebagai teks agar angka 0 di depan tidak hilang
                $table->string('lokasi', 100);                           // = kecamatan
                $table->string('desa', 100);
                $table->unsignedSmallInteger('tinggi_genangan');         // dalam cm
                $table->date('tanggal_kejadian');
                $table->text('keterangan')->nullable();
                $table->string('foto')->nullable();                      // path foto di storage/app/public
                $table->string('status', 20)->default('Menunggu');       // Menunggu | Diproses | Selesai
                $table->timestamps();
            });

            return;
        }

        Schema::table('laporan', function (Blueprint $table) {
            if (! Schema::hasColumn('laporan', 'no_hp')) {
                $table->string('no_hp', 15)->nullable();
            }
            if (! Schema::hasColumn('laporan', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
            if (! Schema::hasColumn('laporan', 'foto')) {
                $table->string('foto')->nullable();
            }
            if (! Schema::hasColumn('laporan', 'status')) {
                $table->string('status', 20)->default('Menunggu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            foreach (['no_hp', 'keterangan', 'foto', 'status'] as $kolom) {
                if (Schema::hasColumn('laporan', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};
