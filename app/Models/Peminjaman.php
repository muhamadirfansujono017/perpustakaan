<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $table = 'peminjaman';

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function details()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }

    public function peminjamanDetails()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }

    public function dendaTerlambat()
    {
        return $this->hasOne(DendaTerlambat::class);
    }
}
