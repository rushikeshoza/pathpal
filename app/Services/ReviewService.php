<?php

namespace App\Services;

use App\Repositories\ReviewRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReviewService
 *
 * Service class for managing reviews.
 *
 * @package App\Services
 */
class ReviewService
{
    /**
     * @var ReviewRepository The repository for interacting with review data.
     */
    protected $reviewRepository;

    /**
     * ReviewService constructor.
     *
     * @param ReviewRepository $reviewRepository The repository for interacting with review data.
     */
    public function __construct(ReviewRepository $reviewRepository)
    {
        $this->reviewRepository = $reviewRepository;
    }

    /**
     * Get the query builder for reviews
     *
     * @return Builder
     */
    public function getReviewsQuery(): Builder
    {
        return $this->reviewRepository->query();
    }

    /**
     * Find an Review by their UUID.
     * @param string $uuid The UUID of the Review.
     * @return Model|null The Review model or null if not found.
     */
    public function findByReviewUuid(string $uuid): ?Model
    {
        return $this->reviewRepository->findByUuid($uuid);
    }

    /**
     * Update an existing review.
     * @param string $reviewUuid The UUID of the review.
     * @param array  $reviewData The data for updating the review.
     * @return boolean true if the update is successful; false otherwise.
     */
    public function updateReview(string $reviewUuid, array $reviewData): bool
    {
        return $this->reviewRepository->updateByUuid($reviewUuid, $reviewData);
    }

}
