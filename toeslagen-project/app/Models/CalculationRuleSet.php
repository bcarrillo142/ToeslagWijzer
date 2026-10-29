<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalculationRuleSet extends Model
{
    protected $fillable = ['allowance_slug', 'benefit_year', 'version', 'source_title', 'source_url', 'checked_at', 'rules'];
    protected function casts(): array { return ['rules' => 'array', 'checked_at' => 'datetime', 'benefit_year' => 'integer']; }
    public function calculations(): HasMany { return $this->hasMany(Calculation::class); }
}
