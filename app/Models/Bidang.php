<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bidang extends Model
{
    use HasFactory;

    protected $table = 'bidang'; 

    protected $fillable = [
        'kode_bidang',
        'nama_bidang',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_bidang', 'bidang_id', 'user_id');
    }
}
