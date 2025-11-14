<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrustpilotSource extends Model
{
    protected $table = 'trustpilot_sources';

    public const STATUS_PENDING = 0;
    public const STATUS_PARSING = 1;
    public const STATUS_COMPLETED = 2;
    public const STATUS_FAILED = 3;

    /**
     * @return string
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Awaiting parsing',
            self::STATUS_PARSING => 'Parsing',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_FAILED => 'Failed',
            default => 'Unknown',
        };
    }

    protected $fillable = [
        'user_id',
        'url',
        'status',
    ];

    /**
     * @return HasMany
     */
    public function trustpilotReviews(): HasMany
    {
        return $this->hasMany(TrustpilotReview::class, 'trustpilot_source_id', 'id');
    }
}
