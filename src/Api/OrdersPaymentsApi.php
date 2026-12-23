<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{CreateOrderPaymentBody, CreateOrderPaymentResponse201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersPaymentsApi extends MollieSDK
{
    public static function postByOrderId(
        string $orderId,
        CreateOrderPaymentBody $body,
        ?Connector $connector = null,
    ): CreateOrderPaymentResponse201 {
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
            responses: [201 => CreateOrderPaymentResponse201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
