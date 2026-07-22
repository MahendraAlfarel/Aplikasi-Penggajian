<?php

namespace App\Models;

use App\Models\KeteranganGaji;
use App\Models\SlipGaji;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGaji extends Model
{
    // Nama Table Sesuai Keinginan

    protected $table = 'detail_gaji';

    protected $primaryKey = 'no_ref';

    protected $fillable = ['no', 'no_ref', 'nominal'];

    public $timestamps = false;

    public function keterangan_gaji(): BelongsTo
    {
        return $this->belongsTo(KeteranganGaji::class, 'no', 'no');
    }

    public function slip_gaji(): BelongsTo
    {
        return $this->belongsTo(SlipGaji::class, 'no_ref', 'no_ref');
    }
}
