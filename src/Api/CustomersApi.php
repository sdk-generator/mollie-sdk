<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Customer;
use \MollieSDK\DTOs\Customers\Post;
use \MollieSDK\DTOs\Customers\ByCustomerId\Patch;
use \MollieSDK\DTOs\Customers\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/customers',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Customer {
        return self::call(
            method: Methods::POST,
            uri: '/customers',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Customer::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByCustomerId(
        string $customerId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/customers/{customerId}',
            path: new UriParams(['customerId' => $customerId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByCustomerId(
        string $customerId,
        ?Connector $connector = null,
    ): Customer {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}',
            path: new UriParams(['customerId' => $customerId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Customer::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByCustomerId(
        string $customerId,
        Patch $body,
        ?Connector $connector = null,
    ): Customer {
        return self::call(
            method: Methods::PATCH,
            uri: '/customers/{customerId}',
            path: new UriParams(['customerId' => $customerId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Customer::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
