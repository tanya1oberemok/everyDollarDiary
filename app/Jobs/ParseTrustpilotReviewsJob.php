<?php

namespace App\Jobs;

use App\Models\TrustpilotSource;
use App\Services\TrustpilotParser\TrustpilotParserInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ParseTrustpilotReviewsJob implements ShouldQueue
{
    use Queueable;

    protected TrustpilotSource $source;

    /**
     * Create a new job instance.
     */
    public function __construct(TrustpilotSource $source)
    {
        $this->source = $source;
    }
    /**
     * Execute the job.
     */
    public function handle(TrustpilotParserInterface $trustpilotParserService): void
    {
        $trustpilotParserService->parseUrl($this->source);
    }
}
