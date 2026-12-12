<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pacient extends Model
{
    protected $table = 'pacients';

    protected $primaryKey = 'pac_id';

    protected $fillable = ['fam_id', 'nom', 'data_naix'];

    protected function casts(): array
    {
        return [
            'data_naix' => 'date',
        ];
    }

    public function familia(): BelongsTo
    {
        return $this->belongsTo(Familia::class, 'fam_id', 'user_id');
    }
}
