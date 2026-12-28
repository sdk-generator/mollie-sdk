<?php
declare(strict_types=1);

namespace MollieSDK\Api\Wallets\Applepay;

use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Wallets\Applepay\Sessions\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SessionsApi extends MollieSDK
{
    public static function post(
        Post $body,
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
