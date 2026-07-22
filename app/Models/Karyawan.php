<?php

namespace App\Models;

use App\Models\Perusahaan;
use App\Models\SlipGaji;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    // Nama Table Sesuai Keinginan

    protected $table = 'karyawan';

    protected $primaryKey = 'kode_karyawan';

    protected $fillable = ['nama', 'alamat', 'jabatan', 'no_telp', 'email', 'no_rekening', 'rek_bank', 'perusahaan_id'];

    public $timestamps = false;

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id', 'id');
    }

    public function slip_gaji(): HasMany
    {
        return $this->hasMany(SlipGaji::class);
    }
}
