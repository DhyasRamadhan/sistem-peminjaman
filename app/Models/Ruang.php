<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruangs';

    protected $fillable = [
        'nama_ruang',
        'kapasitas',
        'gedung',
        'lantai',
        'status'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
