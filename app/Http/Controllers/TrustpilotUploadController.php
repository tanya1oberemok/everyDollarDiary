<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrustpilotUpload\StoreRequest;
use App\Models\TrustpilotSource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class TrustpilotUploadController
{
    public function index()
    {
        return Inertia::render('TrustpilotUpload/Index');
    }

    public function store(StoreRequest $request)
    {
        try {
            $file = $request->file('file');
            $contents = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            $added = 0;

            foreach ($contents as $line) {
                $url = trim($line);
                if (!empty($url)) {
                    $created = TrustpilotSource::firstOrCreate(
                        [
                            'url' => $url
                        ],
                        [
                            'user_id' => Auth::id(),
                            'status' => TrustpilotSource::STATUS_PENDING
                        ]
                    );

                    if ($created->wasRecentlyCreated) {
                        $added++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => "The file has been successfully processed. {$added} new links have been added.",
            ]);
        } catch (\Throwable $e) {
            Log::error('Error loading Trustpilot file: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the file.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
