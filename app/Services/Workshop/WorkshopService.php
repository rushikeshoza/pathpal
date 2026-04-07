<?php declare(strict_types=1);
// app/Services/Workshop/WorkshopService.php

namespace App\Services\Workshop;

use App\Contracts\Frontend\IWorkshopRepository;
use App\Contracts\Frontend\IWorkshopService;
use App\DTO\Workshop\WorkshopListingDTO;
use App\Enums\WorkshopStatusEnum;
use App\DTO\Frontend\WorkshopSearchCriteriaDTO;
use App\Models\Workshop;
use App\Traits\HasPresignedUrls;
use App\Repositories\Frontend\WorkshopBookingRepository;
use App\Services\WorkshopAdminSupport;
use Illuminate\Support\Collection;
use Carbon\Carbon;

/**
 * Class WorkshopService
 *
 * Service for frontend workshop business logic.
 *
 * @package App\Services\Workshop
 */
class WorkshopService implements IWorkshopService
{
    use HasPresignedUrls;

    /** @var IWorkshopRepository */
    private IWorkshopRepository $workshopRepository;

    /** @var WorkshopBookingRepository */
    private WorkshopBookingRepository $bookingRepository;

    /** @var WorkshopAdminSupport */
    private WorkshopAdminSupport $workshopAdminSupport;

    /**
     * WorkshopService constructor.
     *
     * @param IWorkshopRepository       $workshopRepository
     * @param WorkshopBookingRepository $bookingRepository
     * @param WorkshopAdminSupport      $workshopAdminSupport
     */
    public function __construct(
        IWorkshopRepository $workshopRepository,
        WorkshopBookingRepository $bookingRepository,
        WorkshopAdminSupport $workshopAdminSupport
    ) {
        $this->workshopRepository  = $workshopRepository;
        $this->bookingRepository   = $bookingRepository;
        $this->workshopAdminSupport = $workshopAdminSupport;
    }

    /**
     * @inheritDoc
     */
    public function getPaginatedListing(WorkshopSearchCriteriaDTO $criteria): array
    {
        $nowTimestamp = $criteria->now ?Carbon::parse($criteria->now) : now();

        // 1. Get paginated dates
        $datePaginator = $this->workshopRepository->getPaginatedDates(
            $criteria->page,
            3,
            $criteria->timezone,
        ['search' => $criteria->search, 'category_id' => $criteria->categoryId, 'coach_id' => $criteria->coachId]
        );

        $dateKeys = collect($datePaginator->items())->pluck('d')->toArray();

        if (empty($dateKeys)) {
            $dto = new WorkshopListingDTO(
                [],
                null,
                false,
                $this->workshopRepository->getUserCredits($criteria->userId)
            );
            return [
                'success' => true,
                'message' => 'No workshops found.',
                'data' => $dto,
            ];
        }

        // 2. Get total counts and workshops for these dates
        $filters = [
            'search' => $criteria->search,
            'category_id' => $criteria->categoryId,
            'coach_id' => $criteria->coachId,
        ];
        $totalCounts = $this->workshopRepository->getWorkshopsCountsForDates($dateKeys, $criteria->timezone, $filters);
        $workshops = $this->workshopRepository->getWorkshopsForDates($dateKeys, $criteria->timezone, $filters, 5);

        $workshopGroups = [];
        foreach ($dateKeys as $date) {
            $items = $workshops->get($date, collect());

            $items->each(function ($item) use ($criteria, $nowTimestamp) {
                $states = $this->calculateWorkshopStates($item, $criteria->userId, $nowTimestamp);
                foreach ($states as $key => $value) {
                    $item->setAttribute($key, $value);
                }
                $this->transformImages($item);
            });

            $workshopGroups[$date] = [
                'items' => $items->toArray(),
                'total_count' => (int)($totalCounts[$date] ?? 0),
                'has_more_in_date' => ((int)($totalCounts[$date] ?? 0)) > 5,
            ];
        }

        $dto = new WorkshopListingDTO(
            $workshopGroups,
            $datePaginator->hasMorePages() ? $criteria->page + 1 : null,
            $datePaginator->hasMorePages(),
            $this->workshopRepository->getUserCredits($criteria->userId)
            );

        return [
            'success' => true,
            'message' => 'Workshops retrieved successfully.',
            'data' => $dto,
        ];
    }

    /**
     * @inheritDoc
     */
    public function getWorkshopsByDate(WorkshopSearchCriteriaDTO $criteria, string $date): array
    {
        $nowTimestamp = $criteria->now ?Carbon::parse($criteria->now) : now();

        $filters = [
            'search' => $criteria->search,
            'category_id' => $criteria->categoryId,
            'coach_id' => $criteria->coachId,
        ];
        $paginator = $this->workshopRepository->getPaginatedWorkshopsByDate(
            $date,
            $criteria->timezone,
            $criteria->page,
            $criteria->perPage,
            $filters
        );

        $paginator->getCollection()->each(function ($item) use ($criteria, $nowTimestamp) {
            $states = $this->calculateWorkshopStates($item, $criteria->userId, $nowTimestamp);
            foreach ($states as $key => $value) {
                $item->setAttribute($key, $value);
            }
            $this->transformImages($item);
        });

        return [
            'success' => true,
            'message' => 'Workshops for date retrieved successfully.',
            'data' => [
                'items' => $paginator->getCollection()->toArray(),
                'meta' => [
                    'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
                    'has_more' => $paginator->hasMorePages(),
                    'free_workshop_credits' => $this->workshopRepository->getUserCredits($criteria->userId),
                ],
            ],
        ];
    }

    /**
     * @inheritDoc
     */
    public function getWorkshopByUuid(?int $userId, string $uuid, ?string $now = null): ?array
    {
        $workshop = $this->workshopRepository->findByUuid(
            $uuid,
        ['*'],
        ['coach.specialities', 'category']
        );

        if (!$workshop) {
            return null;
        }

        $nowTimestamp = $now ?Carbon::parse($now) : now();

        $states = $this->calculateWorkshopStates($workshop, $userId, $nowTimestamp);
        foreach ($states as $key => $value) {
            $workshop->setAttribute($key, $value);
        }
        $this->transformImages($workshop);

        // Add category name and specialties
        $workshop->setAttribute('category_name', $workshop->category ? $workshop->category->name : 'N/A');
        if ($workshop->coach) {
            $workshop->coach->setAttribute(
                'speciality_names',
                $workshop->coach->specialities->pluck('name')->implode(', ')
            );
        }

        $workshop->setAttribute('free_workshop_credits', $this->workshopRepository->getUserCredits($userId));

        return $workshop->toArray();
    }

    /**
     * @inheritDoc
     */
    public function getListingFilters(): array
    {
        $coaches = $this->workshopRepository->getCoaches();

        return [
            'categories' => $this->workshopRepository->getCategories(),
            'coaches' => $coaches,
        ];
    }

    /**
     * @inheritDoc
     */
    public function getFeaturedWorkshops(?int $userId, int $limit = 1): Collection
    {
        $now = now();
        $workshops = $this->workshopRepository->getFeaturedWorkshops($limit);

        return $workshops->map(function ($item) use ($userId, $now) {
            $states = $this->calculateWorkshopStates($item, $userId, $now);
            foreach ($states as $key => $value) {
                $item->setAttribute($key, $value);
            }
            $this->transformImages($item);
            return $item;
        });
    }

    /**
     * @inheritDoc
     */
    public function getUpcomingWorkshops(?int $userId, int $limit = 8): Collection
    {
        $now = now();
        // Since we don't have getUpcomingWorkshops in Repository yet,
        // we'll use a local query or add it to repository.
        // I'll add it to IWorkshopRepository first.
        $workshops = $this->workshopRepository->getUpcomingWorkshops($limit);

        return $workshops->map(function ($item) use ($userId, $now) {
            $states = $this->calculateWorkshopStates($item, $userId, $now);
            foreach ($states as $key => $value) {
                $item->setAttribute($key, $value);
            }
            $this->transformImages($item);
            return $item;
        });
    }


    /**
     * Calculate all status flags for a workshop relative to a user.
     *
     * @param \App\Models\Workshop $workshop
     * @param int|null $userId
     * @param Carbon|null $now
     * @return array
     */
    private function calculateWorkshopStates(Workshop $workshop, ?int $userId, ?Carbon $now = null): array
    {
        if (!$now) {
            $now = now();
        }

        $startTime = Carbon::parse($workshop->start_time);
        $endTime = Carbon::parse($workshop->end_time);

        // 1. Live status
        $isLive = !empty($workshop->zoom_meeting_id);

        $isBooked = false;
        if ($userId) {
            $isBooked = $this->bookingRepository->isWorkshopBookedByUser((int)$workshop->id, $userId);
        }

        // 3. Full status logic
        $bookedCount = $this->workshopRepository->getWorkshopBookedCount((int)$workshop->id);
        $isFull = ($workshop->max_capacity > 0 && $bookedCount >= $workshop->max_capacity)
            && !$isBooked;

        // 4. Join Now logic
        $joinThreshold = (clone $startTime)->subMinutes(10);
        $canJoin = $isBooked && $now->between($joinThreshold, $endTime);

        return [
            'is_live' => $isLive,
            'is_booked' => $isBooked,
            'is_full' => $isFull,
            'can_join' => $canJoin,
        ];
    }
    /**
     * Transform workshop image and coach profile image paths to presigned URLs.
     *
     * @param \App\Models\Workshop $workshop
     * @return void
     */
    private function transformImages(Workshop $workshop): void
    {
        if ($workshop->workshop_image_path) {
            $workshop->setAttribute('workshop_image', $this->getPresignedUrl($workshop->workshop_image_path));
        }

        if ($workshop->coach && $workshop->coach->profile_image) {
            $workshop->coach->setAttribute(
              'coach_profile_image',
              $this->getPresignedUrl($workshop->coach->profile_image)
            );
        }
    }

    /**
     * @inheritDoc
     */
    public function getArchivedWorkshopsGroupedByCategoryPaginator(int $userId, int $page, int $perPage, array $filters = []): array
    {
        $hasSpecificCategory = !empty($filters['category_id']);

        $categoriesPage = $hasSpecificCategory ? 1 : $page;
        $categoriesPaginator = $this->workshopRepository->getPaginatedArchivedCategories($userId, $perPage, $categoriesPage, $filters);

        $groups = [];
        $overallHasMore = $categoriesPaginator->hasMorePages();

        foreach ($categoriesPaginator->items() as $category) {
             $itemsPage = $hasSpecificCategory ? $page : 1;
             $itemsPerPage = $hasSpecificCategory ? 12 : 5; // Load more per page in dedicated view

             $itemsPaginator = $this->workshopRepository->getArchivedWorkshops(
                 $userId, $itemsPerPage, $itemsPage, array_merge($filters, ['category_id' => $category->id])
             );
             $items = collect($itemsPaginator->items());

             $items->each(function ($item) {
                 $this->transformImages($item);
                 $item->setAttribute('detail_url', route('frontend.workshops.detail', $item->uuid));
                 $item->setAttribute('video_url', $this->resolveVideoUrl($item));
                 
                 $userReview = $item->reviews->first();
                 $item->setAttribute('is_reviewed_by_user', $userReview !== null);
                 $item->setAttribute('user_coach_rating', $userReview ? $userReview->coach_rating : 0);
             });

             $groupHasMore = $itemsPaginator->hasMorePages();
             if ($hasSpecificCategory) {
                 $overallHasMore = $groupHasMore;
             }

             $groups[] = [
                 'category' => $category,
                 'items' => $items,
                 'has_more' => $groupHasMore,
                 'is_dedicated' => $hasSpecificCategory
             ];
        }

        return [
            'success' => true,
            'message' => 'Archived workshops retrieved successfully.',
            'data' => [
                'groups' => $groups,
                'pagination' => [
                    'has_more' => $overallHasMore,
                ]
            ],
        ];
    }

    /**
     * Resolve a presigned playback URL for an archived workshop.
     *
     * Priority:
     *  1. Zoom-recorded session → recording_video_path
     *  2. Admin pre-recorded upload → pre_recorded_video_path
     *
     * @param  \App\Models\Workshop  $workshop
     * @return string|null
     */
    private function resolveVideoUrl(Workshop $workshop): ?string
    {
        if (!empty($workshop->zoom_meeting_id) && !empty($workshop->recording_video_path)) {
            return $this->workshopAdminSupport->getStoredFileUrl($workshop->recording_video_path);
        }

        if (!empty($workshop->pre_recorded_video_path)) {
            return $this->workshopAdminSupport->getStoredFileUrl($workshop->pre_recorded_video_path);
        }

        return null;
    }

    /**
     * @inheritDoc
     */
    public function hasArchivedWorkshops(int $userId): bool
    {
        return $this->workshopRepository->hasArchivedWorkshops($userId);
    }
}
