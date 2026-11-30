<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $fillable = [
        'nama_obat',
        'kategori',
        'stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }
}