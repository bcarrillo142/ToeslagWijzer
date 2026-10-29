<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToeslagRequestMessage extends Model
{
    protected $fillable = ['sender_id', 'body', 'type'];

    public function toeslagRequest(): BelongsTo { return $this->belongsTo(ToeslagRequest::class); }
    public function sender(): BelongsTo { return $this->belongsTo(User::class, 'sender_id'); }
}
