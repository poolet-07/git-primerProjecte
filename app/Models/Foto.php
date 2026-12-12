<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Foto extends Model
{
    protected $table = 'fotos';

    protected $primaryKey = 'foto_id';

    protected $fillable = ['trob_id', 'ruta'];

    public function trobada(): BelongsTo
    {
        return $this->belongsTo(Trobada::class, 'trob_id', 'trob_id');
    }
}
