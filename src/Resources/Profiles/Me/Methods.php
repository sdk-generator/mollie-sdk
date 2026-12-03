<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Profiles\Me;

final class Methods extends \MollieSDK\Client
{
    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/profiles/me/methods/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
    ];

    /**
     * Disable payment method
     */
    public function deleteById(string $id): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_ID), path: ['id' => $id]);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/profiles/me/methods/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\Responses\\Profiles\\Me\\Methods\\ById\\Post',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Enable payment method
     */
    public function postById(string $id): \MollieSDK\Responses\Profiles\Me\Methods\ById\Post
    {
        /** @var \MollieSDK\Responses\Profiles\Me\Methods\ById\Post $result */
        $result = $this->executeArguments(self::operation(self::POST_BY_ID), path: ['id' => $id]);
        return $result;
    }
}
