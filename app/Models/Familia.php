<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Familia extends Model
{
    protected $table = 'families';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'consent_fotos',
        'consent_fotos_at',
        'consent_whatsapp',
        'consent_whatsapp_at',
        'consent_dades',
        'consent_dades_at',
        'poblacio',
    ];

    protected function casts(): array
    {
        return [
            'consent_fotos' => 'boolean',
            'consent_fotos_at' => 'datetime',
            'consent_whatsapp' => 'boolean',
            'consent_whatsapp_at' => 'datetime',
            'consent_dades' => 'boolean',
            'consent_dades_at' => 'datetime',
        ];
    }

    public function usuari(): BelongsTo
    {
        return $this->belongsTo(Usuari::class, 'user_id');
    }

    public function pacients(): HasMany
    {
        return $this->hasMany(Pacient::class, 'fam_id');
    }

    public function solicituds(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'fam_id');
    }
}
