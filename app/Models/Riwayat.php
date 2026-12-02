<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Operasional;
use App\Models\Kendaraan;
use App\Models\User;

class Riwayat extends Model
{
    protected $casts = [
        'jumlah_liter' => 'decimal:2',
        'harga_perliter' => 'decimal:2',
        'harga_total' => 'decimal:2',
        'tanggal_upload_struk' => 'datetime',
    ];

    protected $fillable = [
        'user_id', // Tambahkan ini
        'file_struk',
        'jenis_bbm',
        'jumlah_liter',
        'harga_perliter',
        'harga_total',
        'tanggal_upload_struk',
        'kendaraan_id',
        'operasional_id',
    ];

    /**
     * Get the operasional that owns the Riwayat
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
        
    }

    public function kendaraan()
{
    return $this->belongsTo(Kendaraan::class);
}

    public function operasional(): BelongsTo
    {
        return $this->belongsTo(Operasional::class);
    }
}
