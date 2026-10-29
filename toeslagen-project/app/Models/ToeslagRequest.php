<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ToeslagRequest extends Model
{
    protected $fillable = ['allowance_slug', 'benefit_year', 'status', 'data', 'submitted_at'];
    protected function casts(): array { return ['data' => 'array', 'benefit_year' => 'integer', 'submitted_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
