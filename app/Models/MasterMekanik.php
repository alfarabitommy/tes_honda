<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterMekanik extends Model
{
    protected $table = 'master_mekaniks';

    protected $fillable = ['KodeMekanik', 'NamaMekanik', 'NoTelp', 'Spesialisasi'];
}
