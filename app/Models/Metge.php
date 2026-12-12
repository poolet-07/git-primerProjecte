<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Metge extends Model
{
    protected $table = 'metges';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $fillable = ['user_id', 'hospital', 'comite_experts'];

    protected function casts(): array
    {
        return [
            'comite_experts' => 'boolean',
        ];
    }

    public function usuari(): BelongsTo
    {
        return $this->belongsTo(Usuari::class, 'user_id');
    }
}
