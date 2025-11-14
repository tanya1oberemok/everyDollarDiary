<?php

namespace App\Services\TrustpilotParser;

use App\Models\TrustpilotSource;

interface TrustpilotParserInterface
{
    /**
     * @param TrustpilotSource $trustpilotSource
     *
     * @return int
     */
    public function parseUrl(TrustpilotSource $trustpilotSource): int;
}
