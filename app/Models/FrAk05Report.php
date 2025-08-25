<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrAk05Report extends Model
{
    use HasFactory;

    protected $table = 'fr_ak05_reports';

    protected $fillable = [
        'assesment_id',
        'asesor_id',
        'daftar_asesi',
        'rekomendasi',
        'unit_kompetensi_bk',
        'aspek_positif',
        'aspek_negatif',
        'penolakan_hasil_asesmen',
        'saran_perbaikan',
        'tanda_tangan_asesor',
        'no_registrasi_asesor',
        'tanggal_laporan',
    ];

    protected $casts = [
        'daftar_asesi' => 'array',
        'unit_kompetensi_bk' => 'array',
        'penolakan_hasil_asesmen' => 'boolean',
        'tanggal_laporan' => 'date',
    ];

    public function assesment()
    {
        return $this->belongsTo(Assesment::class, 'assesment_id');
    }

    public function asesor()
    {
        return $this->belongsTo(Assesor::class, 'asesor_id');
    }
}
