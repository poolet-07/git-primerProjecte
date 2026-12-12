<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Presentacio extends Model
{
    protected $table = 'presentacions';

    protected $primaryKey = 'pre_id';

    protected $fillable = ['titol', 'ponent', 'data'];

    protected function casts(): array
    {
        return [
            'data' => 'date',
        ];
    }

    public function documents_pre(): HasMany
    {
        return $this->hasMany(DocumentPre::class, 'pre_id');
    }

    public function fotos_pre(): HasMany
    {
        return $this->hasMany(FotoPre::class, 'pre_id');
    }
}
