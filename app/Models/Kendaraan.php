<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'kode_kendaraan',
        'nama_kendaraan',
        'jenis_kendaraan',
        'merek_kendaraan',
        'seri_model',
        'plat_nomor',
        'nomor_rangka',
        'tahun_perakitan',
    ];

    /**
     * Get all of the operasionals for the Kendaraan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function operasionals(): HasMany
    {
        return $this->hasMany(Operasional::class);
    }

    /**
     * The users that belong to the Kendaraan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'operasionals')->withPivot('foto_kendaraan', 'foto_stnk', 'tanggal_operasional', 'tujuan', 'jarak_tempuh')->withTimestamps();
    }
}