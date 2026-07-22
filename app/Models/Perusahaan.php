<?php

namespace App\Models;

use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    // Nama Table Sesuai Keinginan

    protected $table = 'perusahaan';

    protected $guarded = ['id'];
    protected $fillable = ['nama', 'alamat', 'no_telp', 'email'];

    public $timestamps = false;

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class);
    }
}
