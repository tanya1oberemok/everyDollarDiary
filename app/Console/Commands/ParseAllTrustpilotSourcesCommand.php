<?php

namespace App\Console\Commands;

use App\Models\TrustpilotSource;
use App\Services\TrustpilotParser\TrustpilotParserInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ParseAllTrustpilotSourcesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'start:parse-all-trustpilot-sources';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Parse all Trustpilot sources via the TrustpilotParserInterface interface';

    protected TrustpilotParserInterface $trustpilotParserService;
    public function __construct(TrustpilotParserInterface $trustpilotParserService)
    {
        parent::__construct();
        $this->trustpilotParserService = $trustpilotParserService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        TrustpilotSource::query()
            ->chunkById(10, function ($sources) {
                foreach ($sources as $source) {
                    try {
                        $this->trustpilotParserService->parseUrl($source);
                    } catch (\Throwable $e) {
                        $this->error("Error during parsing {$source->url}: " . $e->getMessage());
                        Log::error("Error parsing Trustpilot source {$source->id}: {$e}");
                    }
                }
            });

        $this->info('Parsing of all sources is complete!');
    }
}
