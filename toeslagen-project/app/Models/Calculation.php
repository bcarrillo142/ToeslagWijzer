<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Calculation extends Model
{
    protected $fillable = ['calculation_rule_set_id', 'allowance_slug', 'benefit_year', 'inputs', 'result_status', 'eligibility_status', 'estimated_monthly_amount', 'estimated_period_amount', 'payment_frequency', 'explanation', 'assumptions', 'calculated_at'];
    protected function casts(): array { return ['inputs' => 'array', 'assumptions' => 'array', 'benefit_year' => 'integer', 'calculated_at' => 'datetime', 'estimated_monthly_amount' => 'decimal:2', 'estimated_period_amount' => 'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function ruleSet(): BelongsTo { return $this->belongsTo(CalculationRuleSet::class, 'calculation_rule_set_id'); }
}
