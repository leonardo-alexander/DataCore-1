<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $fillable = ['collection_id', 'title', 'type', 'options', 'position'];

    protected $casts = ['options' => 'array'];

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }
}
