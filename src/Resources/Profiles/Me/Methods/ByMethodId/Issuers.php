<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Profiles\Me\Methods\ByMethodId;

final class Issuers extends \MollieSDK\Client
{
    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/profiles/me/methods/{methodId}/issuers/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
    ];

    /**
     * Disable payment method issuer
     */
    public function deleteById(\MollieSDK\PathParams\Profiles\Me\Methods\ByMethodId\Issuers\ById $identifier): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/profiles/me/methods/{methodId}/issuers/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
    ];

    /**
     * Enable payment method issuer
     */
    public function postById(\MollieSDK\PathParams\Profiles\Me\Methods\ByMethodId\Issuers\ById $identifier): void
    {
        $this->executeArguments(self::operation(self::POST_BY_ID), path: $identifier);
        return;
    }
}
