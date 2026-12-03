<?php

declare(strict_types=1);

namespace MollieSDK\Payments\ByPaymentId;

final class Captures extends \MollieSDK\MollieAPISDK
{
    /** GET /payments/{paymentId}/captures [operationId: listCaptures] */
    /**
     * List captures
     */
    public static function get(string $paymentId): \MollieSDK\Responses\Payments\ByPaymentId\Captures\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Captures::class)->get($paymentId);
    }

    /** POST /payments/{paymentId}/captures [operationId: createCapture] */
    /**
     * Create capture
     */
    public static function post(string $paymentId, \MollieSDK\Requests\Payments\ByPaymentId\Captures\Post $payload): \MollieSDK\Responses\Payments\ByPaymentId\Captures\Post
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Captures::class)->post($paymentId, $payload);
    }

    /** GET /payments/{paymentId}/captures/{id} [operationId: getCapture] */
    /**
     * Get capture
     */
    public static function getById(\MollieSDK\PathParams\Payments\ByPaymentId\Captures\ById $identifier): \MollieSDK\DTOs\Capture
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Captures::class)->getById($identifier);
    }
}
