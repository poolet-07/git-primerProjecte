<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servei extends Model
{
    protected $table = 'serveis';

    protected $primaryKey = 'servei_id';

    protected $fillable = ['tipus'];
}
