<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPart extends Model
{
    protected $table = 'master_parts';
    protected $primaryKey = 'PartNumber';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['PartNumber', 'NamaPart', 'Harga', 'QtyStock', 'QtyRFS', 'QtyBook'];
}
