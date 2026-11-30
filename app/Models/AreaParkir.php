<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AreaParkir extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'area_parkirs';

    protected $fillable = [
        'nama_area',
        'jenis_kendaraan_id',
        'kapasitas',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function jenisKendaraan(): BelongsTo
    {
        return $this->belongsTo(JenisKendaraan::class);
    }

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }
}
