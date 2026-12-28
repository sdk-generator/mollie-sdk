<?php
declare(strict_types=1);

namespace MollieSDK\Api\Customers\ByCustomerId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Mandate;
use \MollieSDK\DTOs\Customers\ByCustomerId\Mandates\Post;
use \MollieSDK\DTOs\Customers\ByCustomerId\Mandates\Get\Response200;
use \MollieSDK\Path\Customers\ByCustomerId\Mandates\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandatesApi extends MollieSDK
{
    public static function getByCustomerId(
        string $customerId,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/mandates',
            path: new UriParams(['customerId' => $customerId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByCustomerId(
        string $customerId,
        Post $body,
        ?Connector $connector = null,
    ): Mandate {
        return self::call(
            method: Methods::POST,
            uri: '/customers/{customerId}/mandates',
            path: new UriParams(['customerId' => $customerId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Mandate::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByCustomerIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/customers/{customerId}/mandates/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByCustomerIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): Mandate {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/mandates/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Mandate::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
