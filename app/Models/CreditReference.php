<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditReference extends Model
{
    protected $fillable = [
        'credit_application_id', 'full_name', 'phone', 'relationship', 'has_whatsapp', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'has_whatsapp' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function creditApplication(): BelongsTo
    {
        return $this->belongsTo(CreditApplication::class);
    }
}
