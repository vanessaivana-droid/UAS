<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'table_mahasiswa';

    protected $fillable = [
        'Fullname',
        'NIM',
        'NIDN',
        'Tempat_Lahir',
        'Tanggal_Lahir',
        'Alamat',
    ];

    protected $casts = [
        'Tanggal_Lahir' => 'date',
    ];

    public function krs()
    {
        return $this->hasMany(KRS::class, 'kode_mahasiswa');
    }
}
