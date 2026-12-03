<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Profiles;

final class Me extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/profiles/me',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Profiles\\Me\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get current profile
     */
    public function get(): \MollieSDK\Responses\Profiles\Me\Get
    {
        /** @var \MollieSDK\Responses\Profiles\Me\Get $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }
}
