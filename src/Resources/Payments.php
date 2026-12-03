<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Payments extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/payments',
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
                        'type' => '\\MollieSDK\\DTOs\\PaymentList',
                        'schemaNullable' => false,
                        'mediaType' => 'application/hal+json',
                        'encoding' => 'json',
                    ],
                    [
                        'type' => '\\MollieSDK\\DTOs\\PaymentList',
                        'schemaNullable' => false,
                        'mediaType' => 'application/json',
                        'encoding' => 'json',
                    ],
                ],
            ],
        ],
    ];

    /**
     * List payments
     */
    public function get(): \MollieSDK\DTOs\PaymentList
    {
        /** @var \MollieSDK\DTOs\PaymentList $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/payments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\Responses\\Payments\\Post',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Payments\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create payment
     */
    public function post(\MollieSDK\Requests\Payments\Post $payload): \MollieSDK\Responses\Payments\Post
    {
        /** @var \MollieSDK\Responses\Payments\Post $result */
        $result = $this->executeBody(self::operation(self::POST), $payload);
        return $result;
    }

    private const array DELETE_BY_PAYMENT_ID = [
        'method' => 'DELETE',
        'path' => '/payments/{paymentId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
    ];

    /**
     * Cancel payment
     */
    public function deleteByPaymentId(string $paymentId): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_PAYMENT_ID), path: ['paymentId' => $paymentId]);
        return;
    }

    private const array GET_BY_PAYMENT_ID = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Payments\\ByPaymentId\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get payment
     */
    public function getByPaymentId(string $paymentId): \MollieSDK\Responses\Payments\ByPaymentId\Get
    {
        /** @var \MollieSDK\Responses\Payments\ByPaymentId\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_PAYMENT_ID), path: ['paymentId' => $paymentId]);
        return $result;
    }

    private const array PATCH_BY_PAYMENT_ID = [
        'method' => 'PATCH',
        'path' => '/payments/{paymentId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Payments\\ByPaymentId\\Patch',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Payments\\ByPaymentId\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update payment
     */
    public function patchByPaymentId(string $paymentId, \MollieSDK\Requests\Payments\ByPaymentId\Patch $payload): \MollieSDK\Responses\Payments\ByPaymentId\Patch
    {
        /** @var \MollieSDK\Responses\Payments\ByPaymentId\Patch $result */
        $result = $this->executeBody(self::operation(self::PATCH_BY_PAYMENT_ID), $payload, path: ['paymentId' => $paymentId]);
        return $result;
    }
}
