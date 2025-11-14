<?php

namespace App\Services\TrustpilotParser;

use App\Models\TrustpilotReview;
use App\Models\TrustpilotSource;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

trait HasTrustpilotParser
{
    /**
     * Parses one page and recursively moves on to the next
     */
    private function parsePage(TrustpilotSource $source, string $url, int $page = 1): int
    {
        try {
            $source->update(['status' => TrustpilotSource::STATUS_PARSING]);

            $response = Http::withHeaders([
                "User-Agent" => "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
            ])->get($url);

            if (!$response->ok()) {
                Log::error("Failed to load page: {$url}");
                return 0;
            }

            $crawler = new Crawler($response->body());
            $saved = 0;

            $reviewCards = $crawler->filter('[data-testid="service-review-card-v2"]');

            if ($reviewCards->count() === 0) {
                return 0;
            }

            // --- each review card ---
            $reviewCards->each(function (Crawler $node) use ($source, &$saved) {

                // --- avatar ---
                $avatarUrl = $node->filter('img[data-consumer-avatar-image]')->count()
                    ? $node->filter('img[data-consumer-avatar-image]')->attr('src')
                    : null;

                $avatarPath = null;
                if ($avatarUrl && str_starts_with($avatarUrl, 'http')) {
                    $extension = pathinfo(parse_url($avatarUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                    $random = substr(str_shuffle('0123456789'), 0, 8);
                    $fileName = 'images/trustpilot_' . date('Ymd') . '_' . $random . '.' . $extension;

                    $image = Http::withHeaders([
                        "User-Agent" => "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
                        "Accept" => "image/webp,image/apng,image/*,*/*;q=0.8",
                        "Referer" => "https://www.trustpilot.com/"
                    ])->get($avatarUrl);

                    if ($image->ok()) {
                        Storage::disk('public')->put($fileName, $image->body());
                        $avatarPath = $fileName;
                    }
                }

                // --- username ---
                $username = $node->filter('a[data-consumer-profile-link] span')->count()
                    ? trim($node->filter('a[data-consumer-profile-link] span')->text())
                    : null;

                // --- Number of user reviews ---
                $reviewsCount = $node->filter('[data-consumer-reviews-count]')->count()
                    ? (int)filter_var(
                        $node->filter('[data-consumer-reviews-count]')->text(),
                        FILTER_SANITIZE_NUMBER_INT
                    )
                    : null;

                // --- Rating ---
                $rating = $node->filter('[data-service-review-rating]')->count()
                    ? (int)$node->filter('[data-service-review-rating]')->attr('data-service-review-rating')
                    : null;

                // --- Heading ---
                $title = $node->filter('[data-service-review-title-typography]')->count()
                    ? trim($node->filter('[data-service-review-title-typography]')->text())
                    : null;

                // --- Text ---
                $text = $node->filter('[data-service-review-text-typography]')->count()
                    ? trim($node->filter('[data-service-review-text-typography]')->text())
                    : null;

                // --- Date of withdrawal ---
                $reviewDate = $node->filter('time')->count()
                    ? Carbon::parse($node->filter('time')->attr('datetime'))
                    : null;

                // --- Date of experience ---
                $experienceDate = $node->filter('[data-testid="review-badge-date"]')->count()
                    ? Carbon::parse(trim($node->filter('[data-testid="review-badge-date"]')->text()))
                    : null;

                // --- Country ---
                $country = $node->filter('[data-consumer-country-typography]')->count()
                    ? trim($node->filter('[data-consumer-country-typography]')->text())
                    : null;

                // --- Save review ---
                $review = TrustpilotReview::firstOrCreate(
                    [
                        'trustpilot_source_id' => $source->id,
                        'username' => $username,
                        'review_date' => $reviewDate,
                        'title' => $title,
                    ],
                    [
                        'avatar' => $avatarPath,
                        'reviews_count' => $reviewsCount,
                        'rating' => $rating,
                        'text' => $text,
                        'experience_date' => $experienceDate,
                        'country' => $country,
                    ]
                );

                $nestedNodes = $node->filter('div[class*="CDS_Card_card__"], article[class*="CDS_Card_card__"]');

                if ($nestedNodes->count() > 0) {
                    $nestedNodes->each(function(Crawler $nestedNode) use ($review) {
                        $nestedUsername = $nestedNode->filter('p[data-service-review-business-reply-title-typography]')->count()
                            ? trim($nestedNode->filter('p[data-service-review-business-reply-title-typography]')->text())
                            : null;

                        $nestedAvatarUrl = $nestedNode->filter('img[class*="business-profile-image_image__"]')->count()
                            ? $nestedNode->filter('img[class*="business-profile-image_image__"]')->attr('src')
                            : null;

                        $nestedText = $nestedNode->filter('p[data-service-review-business-reply-text-typography]')->count()
                            ? trim($nestedNode->filter('p[data-service-review-business-reply-text-typography]')->text())
                            : null;

                        $nestedDate = $nestedNode->filter('time[data-service-review-business-reply-date-time-ago]')->count()
                            ? Carbon::parse($nestedNode->filter('time[data-service-review-business-reply-date-time-ago]')->attr('datetime'))
                            : null;

                        $nestedAvatarPath = null;
                        if ($nestedAvatarUrl && str_starts_with($nestedAvatarUrl, 'http')) {
                            $extension = pathinfo(parse_url($nestedAvatarUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                            $random = substr(str_shuffle('0123456789'), 0, 8);
                            $fileName = 'images/trustpilot_nested_' . date('Ymd') . '_' . $random . '.' . $extension;

                            $image = Http::withHeaders([
                                "User-Agent" => "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
                                "Accept" => "image/webp,image/apng,image/*,*/*;q=0.8",
                                "Referer" => "https://www.trustpilot.com/"
                            ])->get($nestedAvatarUrl);

                            if ($image->ok()) {
                                Storage::disk('public')->put($fileName, $image->body());
                                $nestedAvatarPath = $fileName;
                            }
                        }

                        // --- Save nested message ---
                        $review->trustpilotReviewMessages()->create([
                            'username' => $nestedUsername,
                            'avatar' => $nestedAvatarPath,
                            'text' => $nestedText,
                            'message_date' => $nestedDate,
                        ]);
                    });
                }

                $saved++;
            });

            // --- Pagination ---
            $next = $crawler->filter('a[data-pagination-button-next-link="true"]');

            if ($next->count()) {
                $nextUrl = "https://www.trustpilot.com" . $next->attr('href');
                sleep(2); // pause to avoid getting banned
                $saved += $this->parsePage($source, $nextUrl, $page + 1);
            }
            return $saved;
        } catch (\Throwable $e) {
            Log::error("Error parsing page {$page} of {$url}: " . $e->getMessage());
            $source->update(['status' => TrustpilotSource::STATUS_FAILED]);
            return 0;
        }
    }
}
