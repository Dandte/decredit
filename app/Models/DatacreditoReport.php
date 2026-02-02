<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatacreditoReport extends Model
{
    protected $fillable = [
        'credit_application_id', 'document_type', 'document_number', 'score', 'risk_level', 'raw_response', 'consulted_at',
    ];

    protected function casts(): array
    {
        return [
            'raw_response' => 'array',
            'consulted_at' => 'datetime',
        ];
    }

    public function creditApplication(): BelongsTo
    {
        return $this->belongsTo(CreditApplication::class);
    }
}
