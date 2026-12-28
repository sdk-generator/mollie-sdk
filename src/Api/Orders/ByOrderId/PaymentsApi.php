<?php
declare(strict_types=1);

namespace MollieSDK\Api\Orders\ByOrderId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Orders\ByOrderId\Payments\Post;
use \MollieSDK\DTOs\Orders\ByOrderId\Payments\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsApi extends MollieSDK
{
    public static function postByOrderId(
        string $orderId,
        Post $body,
        ?Connector $connector = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/payments',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
