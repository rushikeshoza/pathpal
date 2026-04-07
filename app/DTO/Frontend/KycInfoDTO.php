<?php declare(strict_types=1);

namespace App\DTO\Frontend;

use App\Http\Requests\User\KycStoreRequest;

/**
 * Class KycInfoDTO
 *
 * Immutable DTO for KYC information.
 *
 * @package App\DTO\Frontend
 */
readonly class KycInfoDTO
{
    /**
     * KycInfoDTO constructor.
     *
     * @param int    $countryId
     * @param string $address
     * @param int    $cityId
     * @param int    $stateId
     * @param string $postalCode
     * @param string $mobileCountryCode
     * @param string $mobileNumber
     * @param string $dateOfBirth
     */
    public function __construct(
        public int $countryId,
        public string $address,
        public int $cityId,
        public int $stateId,
        public string $postalCode,
        public string $mobileCountryCode,
        public string $mobileNumber,
        public string $dateOfBirth,
    ) {}

    /**
     * Create DTO from request.
     *
     * @param KycStoreRequest $request
     * @return self
     */
    public static function fromRequest(KycStoreRequest $request): self
    {
        return new self(
            countryId: (int) $request->validated('country_id'),
            address: $request->validated('address'),
            cityId: (int) $request->validated('city_id'),
            stateId: (int) $request->validated('state_id'),
            postalCode: $request->validated('postal_code'),
            mobileCountryCode: $request->validated('mobile_country_code'),
            mobileNumber: $request->validated('mobile_number'),
            dateOfBirth: $request->validated('date_of_birth'),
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
            'country_id'          => $this->countryId,
            'address'             => $this->address,
            'city_id'             => $this->cityId,
            'state_id'            => $this->stateId,
            'postal_code'         => $this->postalCode,
            'mobile_country_code' => $this->mobileCountryCode,
            'mobile_number'       => $this->mobileNumber,
            'date_of_birth'       => $this->dateOfBirth,
        ];
    }
}
