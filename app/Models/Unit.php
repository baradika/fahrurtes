<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'schema_id',
        'unit_ke',
        'kode_unit',
        'judul_unit',
    ];

    public function schema()
    {
        return $this->belongsTo(Schema::class, 'schema_id');
    }
}