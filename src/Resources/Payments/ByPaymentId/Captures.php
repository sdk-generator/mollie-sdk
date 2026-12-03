<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Payments\ByPaymentId;

final class Captures extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}/captures',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Payments\\ByPaymentId\\Captures\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List captures
     */
    public function get(string $paymentId): \MollieSDK\Responses\Payments\ByPaymentId\Captures\Get
    {
        /** @var \MollieSDK\Responses\Payments\ByPaymentId\Captures\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['paymentId' => $paymentId]);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/payments/{paymentId}/captures',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\Responses\\Payments\\ByPaymentId\\Captures\\Post',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Payments\\ByPaymentId\\Captures\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create capture
     */
    public function post(string $paymentId, \MollieSDK\Requests\Payments\ByPaymentId\Captures\Post $payload): \MollieSDK\Responses\Payments\ByPaymentId\Captures\Post
    {
        /** @var \MollieSDK\Responses\Payments\ByPaymentId\Captures\Post $result */
        $result = $this->executeBody(self::operation(self::POST), $payload, path: ['paymentId' => $paymentId]);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}/captures/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Capture',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get capture
     */
    public function getById(\MollieSDK\PathParams\Payments\ByPaymentId\Captures\ById $identifier): \MollieSDK\DTOs\Capture
    {
        /** @var \MollieSDK\DTOs\Capture $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier);
        return $result;
    }
}
