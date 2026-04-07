<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceServicesUuidSupport.php

namespace App\Services\Workplace;

use App\Models\WorkplaceService;
use Illuminate\Support\Str;

class WorkplaceServicesUuidSupport
{
    /**
     * @param WorkplaceService|null $service
     * @return array{uuid:string,shouldPersist:bool}
     */
    public function resolve(?WorkplaceService $service): array
    {
        $uuid = $service?->uuid ? (string) $service->uuid : '';
        $shouldPersist = $service !== null && trim($uuid) === '';

        return [
            'uuid' => trim($uuid) !== '' ? $uuid : (string) Str::uuid(),
            'shouldPersist' => $shouldPersist,
        ];
    }
}

