<?php declare(strict_types=1);

namespace App\DTO\Workplace;

/**
 * Class WorkplaceServiceDTO
 *
 * Data Transfer Object for Workplace Service items shown in the "My Services" dropdown.
 */
class WorkplaceServiceDTO
{
    /**
     * @param string $uuid
     * @param string $title
     * @param string $serviceType
     * @param string|null $serviceUrl
     * @param string|null $contentBody
     * @param string|null $csvPath
     */
    public function __construct(
        public readonly string $uuid,
        public readonly string $title,
        public readonly string $serviceType,
        public readonly ?string $serviceUrl = null,
        public readonly ?string $contentBody = null,
        public readonly ?string $csvPath = null
    ) {
    }

    /**
     * Create from array or model.
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['uuid'] ?? ''),
            (string) ($data['title'] ?? ''),
            (string) ($data['service_type'] ?? ''),
            isset($data['service_url']) ? (string) $data['service_url'] : null,
            isset($data['content_body']) ? (string) $data['content_body'] : null,
            isset($data['csv_path']) ? (string) $data['csv_path'] : null
        );
    }
}
