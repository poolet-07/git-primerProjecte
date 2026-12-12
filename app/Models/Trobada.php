<?php

namespace App\Models;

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

    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'trob_id');
    }
}
