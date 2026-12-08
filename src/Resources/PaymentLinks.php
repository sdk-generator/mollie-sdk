<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class PaymentLinks extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/payment-links',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => null,
                'schemaNullable' => false,
                'alternatives' => [
                    [
                        'type' => '\\MollieSDK\\DTOs\\Payment\\LinkList',
                        'schemaNullable' => false,
                        'mediaType' => 'application/hal+json',
                        'encoding' => 'json',
                    ],
                    [
                        'type' => '\\MollieSDK\\DTOs\\Payment\\LinkList',
                        'schemaNullable' => false,
                        'mediaType' => 'application/json',
                        'encoding' => 'json',
                    ],
                ],
            ],
        ],
    ];

    /**
     * List payment links
     */
    public function get(): \MollieSDK\DTOs\Payment\LinkList
    {
        /** @var \MollieSDK\DTOs\Payment\LinkList $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/payment-links',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Payment\\Link',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\PaymentLinks\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create payment link
     */
    public function post(\MollieSDK\DTOs\PaymentLinks\Post $body): \MollieSDK\DTOs\Payment\Link
    {
        /** @var \MollieSDK\DTOs\Payment\Link $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/payment-links/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Payment\\Link',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get payment link
     */
    public function getById(string $id): \MollieSDK\DTOs\Payment\Link
    {
        /** @var \MollieSDK\DTOs\Payment\Link $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}
