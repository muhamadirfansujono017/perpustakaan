<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    
    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class);
    }

    public function peminjamanDetails()
    {
        return $this->hasMany(PeminjamanDetail::class, 'buku_id');
    }
}
