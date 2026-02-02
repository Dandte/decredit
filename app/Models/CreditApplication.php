<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CreditApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'folio',
        'token',
        'client_id',
        'advisor_id',
        'company_id',
        'branch_id',
        'catalog_product_id',
        'device_price',
        'down_payment',
        'down_payment_min',
        'financed_amount',
        'term_fortnights',
        'biweekly_payment',
        'interest_rate',
        'status',
        'notes',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'token_expires_at',
        'token_used_at',
        'document_type',
        'document_number',
        'client_phone',
        'client_email',
        'client_name',
        'client_last_name',
        'client_address',
        'client_city',
        'client_state',
        'income_source',
        'monthly_income',
        'monthly_expenses',
        'terms_accepted_at',
        'data_auth_accepted_at',
        'decision',
        'decision_details',
        'current_step',
        'contract_number',
        'contract_generated_at',
        'contract_signed_at',
        'contract_signature_code',
        'veriff_session_id',
        'veriff_status',
        'veriff_verified_at',
        'veriff_response',
        'device_imei',
        'enrollment_status',
        'enrollment_response',
        'enrolled_at',
        'continuation_step',
    ];

    protected function casts(): array
    {
        return [
            'device_price' => 'decimal:2',
            'down_payment' => 'decimal:2',
            'down_payment_min' => 'decimal:2',
            'financed_amount' => 'decimal:2',
            'biweekly_payment' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'token_expires_at' => 'datetime',
            'token_used_at' => 'datetime',
            'monthly_income' => 'decimal:2',
            'monthly_expenses' => 'decimal:2',
            'terms_accepted_at' => 'datetime',
            'data_auth_accepted_at' => 'datetime',
            'decision_details' => 'array',
            'contract_generated_at' => 'datetime',
            'contract_signed_at' => 'datetime',
            'veriff_verified_at' => 'datetime',
            'veriff_response' => 'array',
            'enrollment_response' => 'array',
            'enrolled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CreditApplication $app) {
            if (empty($app->folio)) {
                $count = static::withTrashed()->count() + 1;
                $app->folio = 'DC-' . now()->format('Ymd') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
            }
            if (empty($app->token)) {
                $app->token = Str::random(48);
            }
            if (empty($app->token_expires_at)) {
                $app->token_expires_at = now()->addHours(24);
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function catalogProduct(): BelongsTo
    {
        return $this->belongsTo(CatalogProduct::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isTokenValid(): bool
    {
        return $this->status === 'draft'
            && is_null($this->token_used_at)
            && $this->token_expires_at
            && $this->token_expires_at->isFuture();
    }

    public function markTokenUsed(): void
    {
        $this->update(['token_used_at' => now()]);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(CreditVerification::class);
    }

    public function references(): HasMany
    {
        return $this->hasMany(CreditReference::class);
    }

    public function datacreditoReport(): HasOne
    {
        return $this->hasOne(DatacreditoReport::class)->latest();
    }

    public function canContinue(): bool
    {
        return $this->decision === 'pre_approved'
            && in_array($this->status, ['draft', 'submitted'])
            && !$this->hasActiveCredit();
    }

    public function hasActiveCredit(): bool
    {
        if (!$this->document_number) {
            return false;
        }

        return static::where('document_number', $this->document_number)
            ->where('id', '!=', $this->id)
            ->whereIn('status', ['active', 'approved'])
            ->exists();
    }

    public function generateContractNumber(): string
    {
        $date = now()->format('Ymd');
        $count = static::whereNotNull('contract_number')
            ->where('contract_number', 'like', 'CTR-' . $date . '-%')
            ->count() + 1;

        return 'CTR-' . $date . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    public function isVeriffVerified(): bool
    {
        return $this->veriff_status === 'approved' && !is_null($this->veriff_verified_at);
    }

    public function isDeviceEnrolled(): bool
    {
        return $this->enrollment_status === 'enrolled' && !is_null($this->enrolled_at);
    }

    public function calculateDownPaymentPercent(): float
    {
        $score = $this->datacreditoReport?->score ?? 0;
        $securityLevel = $this->catalogProduct?->security_level ?? 'bajo';

        return match (true) {
            $score >= 700 && $securityLevel === 'alto' => 5.0,
            $score >= 700 && $securityLevel === 'medio' => 10.0,
            $score >= 700 => 15.0,
            $score >= 500 && $securityLevel === 'alto' => 10.0,
            $score >= 500 && $securityLevel === 'medio' => 15.0,
            $score >= 500 => 20.0,
            $securityLevel === 'alto' => 15.0,
            $securityLevel === 'medio' => 20.0,
            default => 30.0,
        };
    }
}
