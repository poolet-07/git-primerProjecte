<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitud extends Model
{
    protected $table = 'solicitud';

    protected $primaryKey = 'sol_id';

    protected $fillable = ['fam_id', 'servei_id', 'estat', 'observacions'];

    public function familia(): BelongsTo
    {
        return $this->belongsTo(Familia::class, 'fam_id', 'user_id');
    }

    public function servei(): BelongsTo
    {
        return $this->belongsTo(Servei::class, 'servei_id', 'servei_id');
    }
}
