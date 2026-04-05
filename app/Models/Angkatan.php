<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angkatan extends Model
{
    protected $table = 'angkatan';

    protected $fillable = [
        'tahun',
        'nama_angkatan',
        'nominal_kas_bulanan',
    ];

    public function user()
    {
        return $this->hasMany(User::class);
    }
}
