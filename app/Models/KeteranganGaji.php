<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KeteranganGaji extends Model
{
    // Nama Table Sesuai Keinginan

    protected $table = 'keterangan_gaji';

    protected $primaryKey = 'no';

    protected $fillable = ['keterangan', 'debitkredit'];

    public $timestamps = false;

    public function detail(): HasMany
    {
        return $this->hasMany(Detail_Gaji::class, 'no_ref');
    }
}
