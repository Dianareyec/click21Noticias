<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContestEntry extends Model
{
    protected $fillable = [
        'contest_id',
        'participant_name',
        'email',
        'phone',
        'facebook_handle',
        'ticket_code',
    ];

    public function contest(): BelongsTo
    {
        return $this->belongsTo(Contest::class);
    }
}
