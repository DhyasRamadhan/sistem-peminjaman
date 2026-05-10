<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'peralatans';

    protected $fillable = [
        'kode_peralatan',
        'nama_peralatan',
        'stok',
        'kategori'
    ];

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}
