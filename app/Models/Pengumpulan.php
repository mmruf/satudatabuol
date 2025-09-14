<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengumpulan extends Model
{
    use HasFactory;
    protected $table = 'pengumpulan';

    protected $fillable = [
        'metadata_id',
        'tahun_id',
        'data_kumpul'
    ];

    public function metadata()
    {
        return $this->belongsTo(Metadata::class);
    }

    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }

    public function pemeriksaan()
    {
        return $this->hasOne(Pemeriksaan::class);
    }
}
