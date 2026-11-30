<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('obats', 'kode_obat')) {
            Schema::table('obats', function (Blueprint $table) {
                $table->dropUnique(['kode_obat']);
                $table->dropColumn('kode_obat');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('obats', 'kode_obat')) {
            Schema::table('obats', function (Blueprint $table) {
                $table->string('kode_obat')->nullable()->unique()->after('nama_obat');
            });
        }
    }
};
