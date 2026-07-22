<?php

namespace App\Models;

use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlipGaji extends Model
{
    // Nama Table Sesuai Keinginan
    protected $table = 'Slip_Gaji';

    protected $primaryKey = 'no_ref';

    protected $fillable = ['tgl', 'total_gaji', 'karyawan_id'];

    public $timestamps = false;

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'kode_karyawan');
    }
}
