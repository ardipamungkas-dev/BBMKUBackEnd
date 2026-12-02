<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Operasional extends Model
{
    protected $fillable = [
        'user_id',
        'kendaraan_id',
        'foto_kendaraan',
        'foto_stnk',
        'tanggal_operasional',
        'tujuan',
        'lokasi',
        'jarak_tempuh',
        'foto_stnk',
    ];

    /**
     * Get the user that owns the Operasional
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the kendaraan that owns the Operasional
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }
}