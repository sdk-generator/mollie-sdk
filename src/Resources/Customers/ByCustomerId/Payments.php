<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Customers\ByCustomerId;

final class Payments extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/customers/{customerId}/payments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\PaymentList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List customer payments
     */
    public function get(string $customerId): \MollieSDK\DTOs\PaymentList
    {
        /** @var \MollieSDK\DTOs\PaymentList $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['customerId' => $customerId]);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/customers/{customerId}/payments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\Responses\\Customers\\ByCustomerId\\Payments\\Post',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\Customers\\ByCustomerId\\Payments\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create customer payment
     */
    public function post(string $customerId, \MollieSDK\DTOs\Customers\ByCustomerId\Payments\Post $body): \MollieSDK\Responses\Customers\ByCustomerId\Payments\Post
    {
        /** @var \MollieSDK\Responses\Customers\ByCustomerId\Payments\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['customerId' => $customerId], body: $body);
        return $result;
    }
}
