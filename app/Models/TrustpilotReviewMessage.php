<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustpilotReviewMessage extends Model
{
    protected $table = 'trustpilot_review_messages';

    protected $fillable = [
        'trustpilot_review_id',
        'username',
        'avatar',
        'message_date',
        'text',
    ];

    /**
     * Связь с основным отзывом
     */
    public function trustpilotReview(): BelongsTo
    {
        return $this->belongsTo(TrustpilotReview::class, 'trustpilot_review_id', 'id');
    }
}
