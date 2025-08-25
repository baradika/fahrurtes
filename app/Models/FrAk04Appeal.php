<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrAk04Appeal extends Model
{
    use HasFactory;

    protected $table = 'fr_ak04_appeals';

    protected $fillable = [
        'assesment_id',
        'asesi_id',
        'asesor_id',
        'nama_asesi',
        'nama_asesor',
        'tanggal_banding',
        'proses_banding_dijelaskan',
        'diskusi_dengan_asesor',
        'melibatkan_pihak_lain',
        'alasan_banding',
        'tanda_tangan_asesi',
    ];

    protected $casts = [
        'tanggal_banding' => 'date',
        'proses_banding_dijelaskan' => 'boolean',
        'diskusi_dengan_asesor' => 'boolean',
        'melibatkan_pihak_lain' => 'boolean',
    ];

    public function assesment()
    {
        return $this->belongsTo(Assesment::class, 'assesment_id');
    }

    public function asesi()
    {
        return $this->belongsTo(Assesi::class, 'asesi_id');
    }

    public function asesor()
    {
        return $this->belongsTo(Assesor::class, 'asesor_id');
    }
}
