<?php

declare(strict_types=1);

namespace MollieSDK;

final class Customers extends \MollieSDK\MollieAPISDK
{
    /** GET /customers [operationId: listCustomers] */
    /**
     * List customers
     */
    public static function get(): \MollieSDK\Responses\Customers\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Customers::class)->get();
    }

    /** POST /customers [operationId: createCustomer] */
    /**
     * Create customer
     */
    public static function post(\MollieSDK\DTOs\Customers\Post $body): \MollieSDK\DTOs\Customer
    {
        return self::client()->resource(\MollieSDK\Resources\Customers::class)->post($body);
    }

    /** DELETE /customers/{customerId} [operationId: deleteCustomer] */
    /**
     * Delete customer
     */
    public static function deleteByCustomerId(string $customerId): void
    {
        self::client()->resource(\MollieSDK\Resources\Customers::class)->deleteByCustomerId($customerId);
    }

    /** GET /customers/{customerId} [operationId: getCustomer] */
    /**
     * Get customer
     */
    public static function getByCustomerId(string $customerId): \MollieSDK\DTOs\Customer
    {
        return self::client()->resource(\MollieSDK\Resources\Customers::class)->getByCustomerId($customerId);
    }

    /** PATCH /customers/{customerId} [operationId: updateCustomer] */
    /**
     * Update customer
     */
    public static function patchByCustomerId(string $customerId, \MollieSDK\DTOs\Customers\ByCustomerId\Patch $body): \MollieSDK\DTOs\Customer
    {
        return self::client()->resource(\MollieSDK\Resources\Customers::class)->patchByCustomerId($customerId, $body);
    }
}
