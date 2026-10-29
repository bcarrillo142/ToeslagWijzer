<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Calculation extends Model
{
    protected $fillable = ['allowance_slug', 'benefit_year', 'inputs', 'result_status', 'explanation'];
    protected function casts(): array { return ['inputs' => 'array', 'benefit_year' => 'integer']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
