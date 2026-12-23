<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\RequestApplePayPaymentSessionBody;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WalletsApplepaySessionsApi extends MollieSDK
{
    public static function post(
        RequestApplePayPaymentSessionBody $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/wallets/applepay/sessions',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => null],
            connector: self::connection($connector),
        );
    }
}
