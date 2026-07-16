<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCustomer extends Model
{
    protected $table = 'master_customers';

    protected $fillable = ['KodeCustomer', 'NamaCustomer', 'NoTelp', 'NoPolisi', 'TipeKendaraan'];
}
