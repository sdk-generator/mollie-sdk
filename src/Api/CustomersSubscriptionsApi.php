<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{
    CancelSubscriptionResponse200, CreateSubscriptionBody, Subscription, SubscriptionList, UpdateSubscriptionBody
};
use \MollieSDK\Path\CustomerIdIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersSubscriptionsApi extends MollieSDK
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
        CreateSubscriptionBody $body,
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
        CustomerIdIdPath $path,
        ?Connector $connector = null,
    ): CancelSubscriptionResponse200 {
        return self::call(
            method: Methods::DELETE,
            uri: '/customers/{customerId}/subscriptions/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CancelSubscriptionResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByCustomerIdAndId(
        CustomerIdIdPath $path,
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
        CustomerIdIdPath $path,
        UpdateSubscriptionBody $body,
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
