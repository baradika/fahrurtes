<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assesment extends Model
{
    //
    protected $table = 'assesments';
    protected $fillable = [
        'skema_id',
        'admin_id',
        'assesor_id',
        'asesi_id',
        'tanggal_assessment',
        'status',
        'tuk',
        'catatan_asesor',
        'hasil_asesmen',
    ];

    protected $casts = [
        'tanggal_assessment' => 'date',
    ];

    public function schema()
    {
        return $this->belongsTo(Schema::class, 'skema_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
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
