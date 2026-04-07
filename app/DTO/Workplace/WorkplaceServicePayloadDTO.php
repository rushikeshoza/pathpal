<?php declare(strict_types=1);

namespace App\DTO\Workplace;

use App\Enums\WorkplaceServiceTypeEnum;

readonly class WorkplaceServicePayloadDTO
{
    /**
     * @param string $title
     * @param string $serviceType
     * @param string|null $serviceUrl
     * @param string|null $contentBody
     */
    public function __construct(
        public string $title,
        public string $serviceType,
        public ?string $serviceUrl,
        public ?string $contentBody
    ) {
    }

    /**
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $title = (string) ($data['title'] ?? '');
        $serviceType = (string) ($data['service_type'] ?? '');
        $serviceUrl = isset($data['service_url']) ? trim((string) $data['service_url']) : '';
        $contentBody = isset($data['content_body']) ? trim((string) $data['content_body']) : '';

        $normalizedUrl = $serviceUrl !== '' ? $serviceUrl : null;
        $normalizedBody = $contentBody !== '' ? $contentBody : null;

        if ($serviceType === WorkplaceServiceTypeEnum::URL->value) {
            $normalizedBody = null;
        }

        if ($serviceType === WorkplaceServiceTypeEnum::CONTENT->value) {
            $normalizedUrl = null;
        }

        if ($serviceType === WorkplaceServiceTypeEnum::CSV->value) {
            $normalizedUrl = null;
            $normalizedBody = null;
        }

        return new self($title, $serviceType, $normalizedUrl, $normalizedBody);
    }
}

