<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaJasaBengkel extends Model
{
    protected $table = 'nota_jasa_bengkels';
    protected $primaryKey = 'IDNJB';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDNJB', 'IDWO', 'WaktuNJB', 'IDMekanik', 'TipeUnit',
    ];

    protected $casts = [
        'WaktuNJB' => 'datetime',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'IDWO', 'IDWO');
    }

    public function mekanik()
    {
        return $this->belongsTo(MasterMekanik::class, 'IDMekanik');
    }
}
