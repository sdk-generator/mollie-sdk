<?php

declare(strict_types=1);

namespace MollieSDK\Wallets\Applepay;

final class Sessions extends \MollieSDK\MollieAPISDK
{
    /** POST /wallets/applepay/sessions [operationId: requestApplePayPaymentSession] */
    /**
     * Request Apple Pay Payment Session
     */
    public static function post(\MollieSDK\Requests\Wallets\Applepay\Sessions\Post $payload): void
    {
        self::client()->resource(\MollieSDK\Resources\Wallets\Applepay\Sessions::class)->post($payload);
    }
}
