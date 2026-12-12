<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicacio extends Model
{
    protected $table = 'publicacions';

    protected $primaryKey = 'pub_id';

    protected $fillable = ['autor', 'titol', 'any', 'url', 'revista'];
}
