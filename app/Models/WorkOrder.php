<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $table = 'work_orders';
    protected $primaryKey = 'IDWO';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDWO', 'IDFormSA', 'WaktuWO', 'StatusWO', 'IDMekanik',
        'TotalBayarJasa', 'TotalBayarPart', 'TotalBayarKeseluruhan',
    ];

    protected $casts = [
        'WaktuWO' => 'datetime',
    ];

    public function mekanik()
    {
        return $this->belongsTo(MasterMekanik::class, 'IDMekanik');
    }

    public function formSA()
    {
        return $this->belongsTo(FormServiceAdvisor::class, 'IDFormSA', 'IDFormSA');
    }

    public function details()
    {
        return $this->hasMany(DetailWorkOrder::class, 'IDWO', 'IDWO');
    }

    public function notaJasa()
    {
        return $this->hasMany(NotaJasaBengkel::class, 'IDWO', 'IDWO');
    }

    public function notaParts()
    {
        return $this->hasMany(NotaSukuCadangSO::class, 'IDWO', 'IDWO');
    }
}
