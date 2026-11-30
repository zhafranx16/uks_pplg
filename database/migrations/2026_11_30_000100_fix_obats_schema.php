<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (! Schema::hasColumn('obats', 'stok')) {
                $table->integer('stok')->default(0)->after('kategori');
            }
            if (! Schema::hasColumn('obats', 'kode_obat')) {
                $table->string('kode_obat')->nullable()->unique()->after('nama_obat');
            }
        });

        if (Schema::hasColumn('obats', 'jumlah_stok') && Schema::hasColumn('obats', 'stok')) {
            DB::table('obats')->update(['stok' => DB::raw('jumlah_stok')]);
            Schema::table('obats', function (Blueprint $table) {
                $table->dropColumn('jumlah_stok');
            });
        }

        Schema::table('obats', function (Blueprint $table) {
            $table->string('kategori')->nullable()->change();
            $table->date('tanggal_kadaluarsa')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (Schema::hasColumn('obats', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
            if (Schema::hasColumn('obats', 'kode_obat')) {
                $table->dropUnique(['kode_obat']);
                $table->dropColumn('kode_obat');
            }
        });

        if (Schema::hasColumn('obats', 'stok') && ! Schema::hasColumn('obats', 'jumlah_stok')) {
            Schema::table('obats', function (Blueprint $table) {
                $table->integer('jumlah_stok')->default(0)->after('kategori');
            });
            DB::table('obats')->update(['jumlah_stok' => DB::raw('stok')]);
            Schema::table('obats', function (Blueprint $table) {
                $table->dropColumn('stok');
            });
        }
    }
};
