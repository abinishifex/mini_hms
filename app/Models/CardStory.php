<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardStory extends Model
{
    protected $fillable = [
        'patient_id',
        'visited_date',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'visited_date' => 'datetime',
            'price'        => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
