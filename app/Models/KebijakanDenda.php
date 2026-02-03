<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KebijakanDenda extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function dendaTerlambats()
    {
        return $this->hasMany(DendaTerlambat::class);
    }
}
