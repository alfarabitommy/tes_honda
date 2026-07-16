<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterJasa extends Model
{
    protected $table = 'master_jasas';
    protected $primaryKey = 'IDJob';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['IDJob', 'KodeMotor', 'Keterangan', 'Harga'];
}
