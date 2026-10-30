<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ToeslagRequest extends Model
{
    public const STATUS_CONCEPT = 'concept';
    public const STATUS_INGEDIEND = 'ingediend';
    public const STATUS_IN_BEHANDELING = 'in_behandeling';
    public const STATUS_AANVULLENDE_INFORMATIE = 'aanvullende_informatie_nodig';
    public const STATUS_GOEDGEKEURD = 'goedgekeurd';
    public const STATUS_AFGEWEZEN = 'afgewezen';
    public const STATUS_GEANNULEERD = 'geannuleerd';

    protected $fillable = ['calculation_id', 'allowance_slug', 'benefit_year', 'calculation_year', 'status', 'eligibility_status', 'estimated_monthly_amount', 'estimated_period_amount', 'payment_frequency', 'data', 'submitted_at', 'reviewed_by', 'reviewed_at', 'review_note'];
    protected function casts(): array { return ['data' => 'array', 'benefit_year' => 'integer', 'calculation_year' => 'integer', 'submitted_at' => 'datetime', 'reviewed_at' => 'datetime', 'estimated_monthly_amount' => 'decimal:2', 'estimated_period_amount' => 'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function messages(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ToeslagRequestMessage::class)->oldest(); }
    public function calculation(): BelongsTo { return $this->belongsTo(Calculation::class); }
    public function statusHistory(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ToeslagRequestStatusHistory::class)->latest(); }

    public static function statuses(): array
    {
        return [
            self::STATUS_CONCEPT => 'Concept', self::STATUS_INGEDIEND => 'Ingediend',
            self::STATUS_IN_BEHANDELING => 'In behandeling', self::STATUS_AANVULLENDE_INFORMATIE => 'Aanvullende informatie nodig',
            self::STATUS_GOEDGEKEURD => 'Goedgekeurd', self::STATUS_AFGEWEZEN => 'Afgewezen', self::STATUS_GEANNULEERD => 'Geannuleerd',
        ];
    }

    public function statusLabel(): string { return self::statuses()[$this->status] ?? $this->status; }

    public function canTransitionTo(string $status): bool
    {
        return match ($this->status) {
            self::STATUS_CONCEPT => $status === self::STATUS_INGEDIEND,
            self::STATUS_INGEDIEND => in_array($status, [self::STATUS_IN_BEHANDELING, self::STATUS_AANVULLENDE_INFORMATIE], true),
            self::STATUS_IN_BEHANDELING => in_array($status, [self::STATUS_AANVULLENDE_INFORMATIE, self::STATUS_GOEDGEKEURD, self::STATUS_AFGEWEZEN], true),
            self::STATUS_AANVULLENDE_INFORMATIE => $status === self::STATUS_IN_BEHANDELING,
            default => false,
        };
    }

    public function canBeCancelledBy(User $user): bool
    {
        return $this->user_id === $user->id && in_array($this->status, [self::STATUS_INGEDIEND, self::STATUS_IN_BEHANDELING], true);
    }

    public function canBeDeletedBy(User $user): bool
    {
        return $this->user_id === $user->id && $this->status === self::STATUS_INGEDIEND && $this->reviewed_by === null;
    }
}
