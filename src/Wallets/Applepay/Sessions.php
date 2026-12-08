<?php

declare(strict_types=1);

namespace MollieSDK\Wallets\Applepay;

final class Sessions extends \MollieSDK\MollieAPISDK
{
    /** POST /wallets/applepay/sessions [operationId: requestApplePayPaymentSession] */
    /**
     * Request Apple Pay Payment Session
     */
    public static function post(\MollieSDK\DTOs\Wallets\Applepay\Sessions\Post $body): void
    {
        self::client()->resource(\MollieSDK\Resources\Wallets\Applepay\Sessions::class)->post($body);
    }
}
