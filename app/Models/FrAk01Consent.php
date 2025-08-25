<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrAk01Consent extends Model
{
    use HasFactory;

    protected $table = 'fr_ak01_consents';

    protected $fillable = [
        'assesment_id',
        'assesor_id',
        'asesi_id',
        'skema_judul',
        'skema_nomor',
        'tuk',
        'nama_asesor',
        'nama_asesi',
        'bentuk_bukti_asesmen',
        'tanda_tangan_asesor',
        'tanda_tangan_asesi',
        'tanggal_persetujuan',
    ];

    protected $casts = [
        'tanggal_persetujuan' => 'date',
    ];

    public function assesment()
    {
        return $this->belongsTo(Assesment::class, 'assesment_id');
    }

    public function assesor()
    {
        return $this->belongsTo(Assesor::class, 'assesor_id');
    }

    public function asesi()
    {
        return $this->belongsTo(Assesi::class, 'asesi_id');
    }
}
