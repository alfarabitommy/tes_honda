<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaSukuCadangH3 extends Model
{
    protected $table = 'nota_suku_cadang_h3';

    protected $fillable = [
        'NoNSC', 'PartNumber', 'Qty', 'Harga', 'JumlahBayar', 'IDWO',
    ];

    public function notaSO()
    {
        return $this->belongsTo(NotaSukuCadangSO::class, 'NoNSC', 'NoNSC');
    }

    public function part()
    {
        return $this->belongsTo(MasterPart::class, 'PartNumber', 'PartNumber');
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'IDWO', 'IDWO');
    }
}
