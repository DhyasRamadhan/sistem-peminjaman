<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjam extends Model
{
    use HasFactory;

    protected $table = 'peminjams';

    protected $fillable = [
        'nama',
        'nim_nik',
        'no_hp',
        'jenis_akun'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
