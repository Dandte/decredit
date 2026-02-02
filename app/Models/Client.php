<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'branch_id',
        'advisor_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'curp',
        'ine',
        'birth_date',
        'address',
        'city',
        'state',
        'zip_code',
        'monthly_income',
        'status',
        'username',
        'password',
        'credentials_generated_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'monthly_income' => 'decimal:2',
            'credentials_generated_at' => 'datetime',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function creditApplications(): HasMany
    {
        return $this->hasMany(CreditApplication::class);
    }

    public function setCredentials(string $documentNumber): array
    {
        $base = strtoupper($documentNumber);
        $username = $base;
        $suffix = 1;

        while (static::where('username', $username)->where('id', '!=', $this->id)->exists()) {
            $username = $base . $suffix;
            $suffix++;
        }

        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $plainPassword = '';
        for ($i = 0; $i < 8; $i++) {
            $plainPassword .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $this->update([
            'username' => $username,
            'password' => bcrypt($plainPassword),
            'credentials_generated_at' => now(),
        ]);

        return [
            'username' => $username,
            'password' => $plainPassword,
        ];
    }
}
