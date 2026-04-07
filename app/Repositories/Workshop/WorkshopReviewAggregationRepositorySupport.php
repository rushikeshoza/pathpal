<?php declare(strict_types=1);

namespace App\Repositories\Workshop;

use App\Models\WorkshopReview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Workshop review aggregation helpers for average rating and review count.
 */
class WorkshopReviewAggregationRepositorySupport
{
    private const RATING_ROUND_DECIMALS = 1;

    /**
     * Add workshop average rating and review count to the query.
     */
    public function addWorkshopAverageRatingToQuery(Builder $query): Builder
    {
        $reviewSql = WorkshopReview::perReviewAverageRatingSql('wr.');

        $reviewRatingsSubQuery = WorkshopReview::query()
            ->from('workshop_reviews as wr')
            ->select('wr.workshop_id')
            ->selectRaw(
                'ROUND(AVG(' . $reviewSql . '), ' . self::RATING_ROUND_DECIMALS . ') as average_rating'
            )
            ->selectRaw('COUNT(' . $reviewSql . ') as reviews_count')
            ->groupBy('wr.workshop_id');

        $query->leftJoinSub(
            $reviewRatingsSubQuery,
            'review_ratings',
            static function ($join) {
                $join->on('review_ratings.workshop_id', '=', 'workshops.id');
            }
        );

        $query->addSelect([
            DB::raw('review_ratings.average_rating as average_rating'),
            DB::raw('COALESCE(review_ratings.reviews_count, 0) as reviews_count'),
        ]);

        return $query;
    }

    /**
     * Get workshop average rating summary.
     *
     * @return array{average_rating: float|null, reviews_count: int}
     */
    public function getWorkshopAverageRatingSummary(int $workshopId): array
    {
        $ratingSql = WorkshopReview::perReviewAverageRatingSql();

        $result = WorkshopReview::query()
            ->where('workshop_id', $workshopId)
            ->selectRaw(
                'ROUND(AVG(' . $ratingSql . '), ' . self::RATING_ROUND_DECIMALS . ') as average_rating'
            )
            ->selectRaw('COUNT(' . $ratingSql . ') as reviews_count')
            ->first();

        if ($result === null) {
            return [
                'average_rating' => null,
                'reviews_count' => 0,
            ];
        }

        return [
            'average_rating' => $result->average_rating !== null ? (float) $result->average_rating : null,
            'reviews_count' => (int) $result->reviews_count,
        ];
    }
}

