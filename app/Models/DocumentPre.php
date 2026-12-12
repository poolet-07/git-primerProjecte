<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentPre extends Model
{
    protected $table = 'documents_pre';

    protected $primaryKey = 'doc_id';

    protected $fillable = ['pre_id', 'tipus', 'ruta', 'nom_original'];

    public function presentacio(): BelongsTo
    {
        return $this->belongsTo(Presentacio::class, 'pre_id', 'pre_id');
    }
}
