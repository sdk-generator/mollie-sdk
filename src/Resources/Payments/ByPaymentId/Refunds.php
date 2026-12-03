<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Payments\ByPaymentId;

final class Refunds extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}/refunds',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\RefundList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List payment refunds
     */
    public function get(string $paymentId): \MollieSDK\DTOs\RefundList
    {
        /** @var \MollieSDK\DTOs\RefundList $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['paymentId' => $paymentId]);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/payments/{paymentId}/refunds',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Refund',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Payments\\ByPaymentId\\Refunds\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create payment refund
     */
    public function post(string $paymentId, \MollieSDK\Requests\Payments\ByPaymentId\Refunds\Post $payload): \MollieSDK\DTOs\Refund
    {
        /** @var \MollieSDK\DTOs\Refund $result */
        $result = $this->executeBody(self::operation(self::POST), $payload, path: ['paymentId' => $paymentId]);
        return $result;
    }

    private const array DELETE_BY_REFUND_ID = [
        'method' => 'DELETE',
        'path' => '/payments/{paymentId}/refunds/{refundId}',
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
     * Cancel payment refund
     */
    public function deleteByRefundId(\MollieSDK\PathParams\Payments\ByPaymentId\Refunds\ByRefundId $identifier): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_REFUND_ID), path: $identifier);
        return;
    }

    private const array GET_BY_REFUND_ID = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}/refunds/{refundId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Refund',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get payment refund
     */
    public function getByRefundId(\MollieSDK\PathParams\Payments\ByPaymentId\Refunds\ByRefundId $identifier): \MollieSDK\DTOs\Refund
    {
        /** @var \MollieSDK\DTOs\Refund $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_REFUND_ID), path: $identifier);
        return $result;
    }
}
