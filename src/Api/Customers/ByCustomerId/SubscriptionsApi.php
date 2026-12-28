<?php
declare(strict_types=1);

namespace MollieSDK\Api\Customers\ByCustomerId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\{Subscription, SubscriptionList};
use \MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\Post;
use \MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\ById\Patch;
use \MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\ById\Delete\Response200;
use \MollieSDK\Path\Customers\ByCustomerId\Subscriptions\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsApi extends MollieSDK
{
    public static function getByCustomerId(
        string $customerId,
        ?Connector $connector = null,
    ): SubscriptionList {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/subscriptions',
            path: new UriParams(['customerId' => $customerId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByCustomerId(
        string $customerId,
        Post $body,
        ?Connector $connector = null,
    ): Subscription {
        return self::call(
            method: Methods::POST,
            uri: '/customers/{customerId}/subscriptions',
            path: new UriParams(['customerId' => $customerId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Subscription::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByCustomerIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::DELETE,
            uri: '/customers/{customerId}/subscriptions/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByCustomerIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): Subscription {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/subscriptions/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Subscription::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByCustomerIdAndId(
        ById $path,
        Patch $body,
        ?Connector $connector = null,
    ): Subscription {
        return self::call(
            method: Methods::PATCH,
            uri: '/customers/{customerId}/subscriptions/{id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Subscription::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
