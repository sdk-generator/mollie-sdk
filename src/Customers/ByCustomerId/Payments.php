<?php

declare(strict_types=1);

namespace MollieSDK\Customers\ByCustomerId;

final class Payments extends \MollieSDK\MollieAPISDK
{
    /** GET /customers/{customerId}/payments [operationId: listCustomerPayments] */
    /**
     * List customer payments
     */
    public static function get(string $customerId): \MollieSDK\DTOs\PaymentList
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Payments::class)->get($customerId);
    }

    /** POST /customers/{customerId}/payments [operationId: createCustomerPayment] */
    /**
     * Create customer payment
     */
    public static function post(string $customerId, \MollieSDK\Requests\Customers\ByCustomerId\Payments\Post $payload): \MollieSDK\Responses\Customers\ByCustomerId\Payments\Post
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Payments::class)->post($customerId, $payload);
    }
}
