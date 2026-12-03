<?php

declare(strict_types=1);

namespace MollieSDK\Profiles\Me;

final class Methods extends \MollieSDK\MollieAPISDK
{
    /** DELETE /profiles/me/methods/{id} [operationId: disablePaymentMethod] */
    /**
     * Disable payment method
     */
    public static function deleteById(string $id): void
    {
        self::client()->resource(\MollieSDK\Resources\Profiles\Me\Methods::class)->deleteById($id);
    }

    /** POST /profiles/me/methods/{id} [operationId: enablePaymentMethod] */
    /**
     * Enable payment method
     */
    public static function postById(string $id): \MollieSDK\Responses\Profiles\Me\Methods\ById\Post
    {
        return self::client()->resource(\MollieSDK\Resources\Profiles\Me\Methods::class)->postById($id);
    }
}
