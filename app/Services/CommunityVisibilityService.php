<?php declare(strict_types=1);

namespace App\Services;

use App\Contracts\IUserPhotoPresignedUrlService;
use App\Models\User;
use App\Repositories\CommunityRepository;

/**
 * Handles profile visibility and detail presentation rules.
 */
class CommunityVisibilityService
{
    public function __construct(
        private readonly CommunityRepository $communityRepository,
        private readonly IUserPhotoPresignedUrlService $photoPresignedUrlService
    ) {
    }

    public function getProfileDetails(User $user): array
    {
        $user->loadMissing(['profile.city', 'photos']);
        $this->photoPresignedUrlService->appendToUsers(collect([$user]));

        $senderId = (int) auth()->id();
        $isLiked = $this->communityRepository->isLiked($senderId, $user->id);
        $isConnected = $this->communityRepository->isConnected($senderId, $user->id);
        $context = (string) request()->query('context', '');

        return [
            'success' => true,
            'user' => $user,
            'is_liked' => $isLiked,
            'is_connected' => $isConnected,
            'showMessageButton' => match ($context) {
                'connections' => true,
                'your-likes' => $isConnected,
                default => false,
            },
        ];
    }
}
