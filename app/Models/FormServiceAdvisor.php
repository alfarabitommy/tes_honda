<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormServiceAdvisor extends Model
{
    protected $table = 'form_service_advisors';
    protected $primaryKey = 'IDFormSA';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'IDFormSA', 'IDCustomer', 'WaktuFormSA', 'KeluhanKonsumen', 'NoPlat',
    ];

    protected $casts = [
        'WaktuFormSA' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(MasterCustomer::class, 'IDCustomer');
    }
}
