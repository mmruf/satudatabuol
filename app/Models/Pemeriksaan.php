<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan';

    protected $fillable = [
        'pengumpulan_id',
        'is_verified',
        'user_id',
    ];

    public function dataPengumpulan()
    {
        return $this->belongsTo(DataPengumpulan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
