<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->string('kecamatan', 100)->nullable()->after('lokasi');
        });
        
        DB::table('laporan')->update([
            'kecamatan' => DB::raw('lokasi'),
            'lokasi'    => DB::raw('desa'),
        ]);

        Schema::table('laporan', function (Blueprint $table) {
            $table->dropColumn('desa');
            $table->renameColumn('tinggi_genangan', 'tinggi_air');
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->string('desa', 100)->default('')->after('lokasi');
            $table->renameColumn('tinggi_air', 'tinggi_genangan');
        });

        DB::table('laporan')->update([
            'desa'   => DB::raw('lokasi'),
            'lokasi' => DB::raw('kecamatan'),
        ]);

        Schema::table('laporan', function (Blueprint $table) {
            $table->dropColumn('kecamatan');
        });
    }
};
