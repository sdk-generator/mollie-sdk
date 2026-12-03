<?php

declare(strict_types=1);

namespace MollieSDK\Profiles\Me\Methods\ByMethodId;

final class Issuers extends \MollieSDK\MollieAPISDK
{
    /** DELETE /profiles/me/methods/{methodId}/issuers/{id} [operationId: disablePaymentMethodIssuer] */
    /**
     * Disable payment method issuer
     */
    public static function deleteById(\MollieSDK\PathParams\Profiles\Me\Methods\ByMethodId\Issuers\ById $identifier): void
    {
        self::client()->resource(\MollieSDK\Resources\Profiles\Me\Methods\ByMethodId\Issuers::class)->deleteById($identifier);
    }

    /** POST /profiles/me/methods/{methodId}/issuers/{id} [operationId: enablePaymentMethodIssuer] */
    /**
     * Enable payment method issuer
     */
    public static function postById(\MollieSDK\PathParams\Profiles\Me\Methods\ByMethodId\Issuers\ById $identifier): void
    {
        self::client()->resource(\MollieSDK\Resources\Profiles\Me\Methods\ByMethodId\Issuers::class)->postById($identifier);
    }
}
