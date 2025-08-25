<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrAk02Record extends Model
{
    use HasFactory;

    protected $table = 'fr_ak02_records';

    protected $fillable = [
        'assesment_id',
        'unit_id',
        'kode_unit',
        'judul_unit',
        'jenis_bukti',
        'rekomendasi',
        'tindak_lanjut',
        'komentar_asesor',
        'tanda_tangan_asesi',
        'tanda_tangan_asesor',
        'tanggal_asesmen',
    ];

    protected $casts = [
        'tanggal_asesmen' => 'date',
    ];

    public function assesment()
    {
        return $this->belongsTo(Assesment::class, 'assesment_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
