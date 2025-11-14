<?php

namespace App\Services\TrustpilotParser;

use App\Models\TrustpilotSource;
use Illuminate\Support\Facades\Log;

class TrustpilotParserService implements TrustpilotParserInterface
{
    use HasTrustpilotParser;

    /**
     * @param TrustpilotSource $trustpilotSource
     *
     * @return int
     */
    public function parseUrl(TrustpilotSource $trustpilotSource): int
    {
        try {
            $count = $this->parsePage($trustpilotSource, $trustpilotSource->url);

            $trustpilotSource->update(['status' => TrustpilotSource::STATUS_COMPLETED]);

            return $count;
        } catch (\Throwable $e) {
            Log::error("Error parsing source {$trustpilotSource->url}: " . $e->getMessage());
            $trustpilotSource->update(['status' => TrustpilotSource::STATUS_FAILED]);
            return 0;
        }
    }
}
