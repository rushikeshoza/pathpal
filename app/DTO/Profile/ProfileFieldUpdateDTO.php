<?php declare(strict_types=1);

namespace App\DTO\Profile;

/**
 * Class ProfileFieldUpdateDTO
 *
 * Immutable DTO for updating a single profile field.
 */
final class ProfileFieldUpdateDTO
{
    /**
     * @param string    $field
     * @param mixed     $value
     * @param bool|null $isVisible
     */
    public function __construct(
        public readonly string $field,
        public readonly mixed $value,
        public readonly ?bool $isVisible = null
    ) {
    }

    /**
     * Create DTO from array.
     *
     * @param  array  $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            field: (string) ($data['field'] ?? ''),
            value: $data['value'] ?? null,
            isVisible: isset($data['is_visible']) ? (bool) $data['is_visible'] : null
        );
    }

    /**
     * Convert DTO to array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'field'      => $this->field,
            'value'      => $this->value,
            'is_visible' => $this->isVisible,
        ];
    }
}
