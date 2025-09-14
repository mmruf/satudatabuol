<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataPengumpulan extends Model
{
    use HasFactory;

    protected $table = 'data_pengumpulan';

    protected $fillable = [
        'metadata_id',
        'tahun_id',
        'data_kumpul'
    ];

    protected $casts = [
        'data_json' => 'array',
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
        return $this->hasMany(Pemeriksaan::class);
    }
}
