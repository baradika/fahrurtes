<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrAk03Feedback extends Model
{
    use HasFactory;

    protected $table = 'fr_ak03_feedbacks';

    protected $fillable = [
        'assesment_id',
        'asesi_id',
        'proses_asesmen_dijelaskan',
        'dapat_menilai_diri',
        'diskusi_dengan_asesor',
        'kesempatan_demonstrasi',
        'feedback_hasil',
        'kerahasiaan',
        'catatan_tambahan',
        'tanggal_feedback',
    ];

    protected $casts = [
        'proses_asesmen_dijelaskan' => 'boolean',
        'dapat_menilai_diri' => 'boolean',
        'diskusi_dengan_asesor' => 'boolean',
        'kesempatan_demonstrasi' => 'boolean',
        'feedback_hasil' => 'boolean',
        'kerahasiaan' => 'boolean',
        'tanggal_feedback' => 'date',
    ];

    public function assesment()
    {
        return $this->belongsTo(Assesment::class, 'assesment_id');
    }

    public function asesi()
    {
        return $this->belongsTo(Assesi::class, 'asesi_id');
    }
}
