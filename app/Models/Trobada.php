<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trobada extends Model
{
    protected $table = 'trobades';

    protected $primaryKey = 'trob_id';

    protected $fillable = ['data', 'hora', 'ciutat', 'descripcio', 'pdf_info'];

    protected function casts(): array
    {
        return [
            'data' => 'date',
        ];
    }

    /**
     * La BD guarda l'hora amb segons (H:i:s); a la interfície es mostra sempre
     * sense segons (H:i).
     */
    protected function hora(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value === null ? null : substr($value, 0, 5),
        );
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'trob_id');
    }
}
