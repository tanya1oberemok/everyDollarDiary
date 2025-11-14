<?php

namespace App\Http\Controllers;

use App\Jobs\ParseTrustpilotReviewsJob;
use App\Models\TrustpilotReview;
use App\Models\TrustpilotSource;
use App\Services\TrustpilotParser\TrustpilotParserInterface;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TrustpilotReviewController extends Controller
{
    protected TrustpilotParserInterface $trustpilotParserService;
    public function __construct(TrustpilotParserInterface $trustpilotParserService)
    {
        $this->trustpilotParserService = $trustpilotParserService;
    }

    public function index()
    {
        $trustpilotSource = TrustpilotSource::query()
            ->where('user_id', Auth::id())
            ->withCount('trustpilotReviews as reviews_count')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return Inertia::render('TrustpilotReview/Index', [
            'sources' => $trustpilotSource,
        ]);
    }

    public function show(TrustpilotSource $trustpilotSource)
    {
        $reviews = TrustpilotReview::query()
            ->where('trustpilot_source_id', $trustpilotSource->id)
            ->witH('trustpilotReviewMessages')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return Inertia::render('TrustpilotReview/Reviews', [
            'reviews' => $reviews
        ]);
    }

    public function parse(TrustpilotSource $trustpilotSource)
    {
        if ($trustpilotSource->user_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            ParseTrustpilotReviewsJob::dispatch($trustpilotSource);

            return response()->json([
                'status' => true,
                'message' => 'Parsing completed successfully',
                'source' => $trustpilotSource,
            ]);
        } catch (\Exception $e) {
            $trustpilotSource->update(['status' => TrustpilotSource::STATUS_FAILED]);

            return response()->json([
                'status' => false,
                'message' => 'Parsing failed',
                'source' => $trustpilotSource,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
