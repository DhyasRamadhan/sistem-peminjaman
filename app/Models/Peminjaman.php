<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'peminjam_id',
        'ruang_id',
        'tanggal_pengajuan',
        'tanggal_pakai',
        'durasi',
        'status',
        'waktu_pengembalian',
        'keterangan'
    ];

    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class);
    }

    public function ruang()
    {
        return $this->belongsTo(Ruang::class);
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}
