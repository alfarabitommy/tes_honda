<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailWorkOrder extends Model
{
    protected $table = 'detail_work_orders';
    protected $primaryKey = 'IDDetail';

    protected $fillable = [
        'IDWO', 'JenisPenanganan', 'Biaya', 'Deskripsi', 'Qty',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'IDWO', 'IDWO');
    }
}
