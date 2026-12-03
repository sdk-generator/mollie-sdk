<?php

declare(strict_types=1);

namespace MollieSDK\Customers\ByCustomerId;

final class Mandates extends \MollieSDK\MollieAPISDK
{
    /** GET /customers/{customerId}/mandates [operationId: listMandates] */
    /**
     * List mandates
     */
    public static function get(string $customerId): \MollieSDK\Responses\Customers\ByCustomerId\Mandates\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Mandates::class)->get($customerId);
    }

    /** POST /customers/{customerId}/mandates [operationId: createMandate] */
    /**
     * Create mandate
     */
    public static function post(string $customerId, \MollieSDK\Requests\Customers\ByCustomerId\Mandates\Post $payload): \MollieSDK\DTOs\Mandate
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Mandates::class)->post($customerId, $payload);
    }

    /** DELETE /customers/{customerId}/mandates/{id} [operationId: revokeMandate] */
    /**
     * Revoke mandate
     */
    public static function deleteById(\MollieSDK\PathParams\Customers\ByCustomerId\Mandates\ById $identifier): void
    {
        self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Mandates::class)->deleteById($identifier);
    }

    /** GET /customers/{customerId}/mandates/{id} [operationId: getMandate] */
    /**
     * Get mandate
     */
    public static function getById(\MollieSDK\PathParams\Customers\ByCustomerId\Mandates\ById $identifier): \MollieSDK\DTOs\Mandate
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Mandates::class)->getById($identifier);
    }
}
