<?php
declare(strict_types=1);

namespace MollieSDK\Api\Customers\ByCustomerId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\PaymentList;
use \MollieSDK\DTOs\Customers\ByCustomerId\Payments\Post;
use \MollieSDK\DTOs\Customers\ByCustomerId\Payments\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsApi extends MollieSDK
{
    public static function getByCustomerId(
        string $customerId,
        ?Connector $connector = null,
    ): PaymentList {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/payments',
            path: new UriParams(['customerId' => $customerId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByCustomerId(
        string $customerId,
        Post $body,
        ?Connector $connector = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/customers/{customerId}/payments',
            path: new UriParams(['customerId' => $customerId]),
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
