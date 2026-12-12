<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoPre extends Model
{
    protected $table = 'fotos_pre';

    protected $primaryKey = 'foto_id';

    protected $fillable = ['pre_id', 'ruta'];

    public function presentacio(): BelongsTo
    {
        return $this->belongsTo(Presentacio::class, 'pre_id', 'pre_id');
    }
}
