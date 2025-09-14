<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tahun extends Model
{
    use HasFactory;

    protected $table = 'tahun';

    protected $fillable = [
        'nama_tahun',
    ];

    public function dataPengumpulan()
    {
        return $this->hasMany(DataPengumpulan::class);
    }
}
