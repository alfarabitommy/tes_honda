<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaSukuCadangSO extends Model
{
    protected $table = 'nota_suku_cadang_s_o';
    protected $primaryKey = 'NoNSC';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'NoNSC', 'TglNSC', 'IDCustomer', 'IDWO',
        'Amount', 'DiskonPart', 'TotalAmount',
    ];

    protected $casts = [
        'TglNSC' => 'datetime',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'IDWO', 'IDWO');
    }

    public function customer()
    {
        return $this->belongsTo(MasterCustomer::class, 'IDCustomer');
    }

    public function details()
    {
        return $this->hasMany(NotaSukuCadangH3::class, 'NoNSC', 'NoNSC');
    }
}
