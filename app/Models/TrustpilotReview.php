<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrustpilotReview extends Model
{
    protected $table = 'trustpilot_reviews';

    protected $fillable = [
        'trustpilot_source_id',
        'avatar',
        'username',
        'reviews_count',
        'rating',
        'title',
        'text',
        'review_date',
        'experience_date',
        'country',
    ];

    /**
     * @return BelongsTo
     */
    public function trustpilotSource(): BelongsTo
    {
        return $this->belongsTo(TrustpilotSource::class, 'trustpilot_source_id', 'id');
    }

    public function trustpilotReviewMessages(): HasMany
    {
        return $this->hasMany(TrustpilotReviewMessage::class, 'trustpilot_review_id', 'id');
    }
}
