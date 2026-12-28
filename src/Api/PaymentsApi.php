<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\PaymentList;
use \MollieSDK\DTOs\Payments\Post;
use \MollieSDK\DTOs\Payments\ByPaymentId\Patch;
use \MollieSDK\DTOs\Payments\ByPaymentId\Get\Response200;
use \MollieSDK\DTOs\Payments\ByPaymentId\Patch\Response200 as PatchResponse200;
use \MollieSDK\DTOs\Payments\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class PaymentsApi extends MollieSDK
{
    public static function get(
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PaymentList {
        $connector = self::connection($connector);
        /** @var PaymentList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payments',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ['application/json' => PaymentList::class, 'application/hal+json' => PaymentList::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/hal+json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/payments',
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

    public static function deleteByPaymentId(
        string $paymentId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/payments/{paymentId}',
            path: new UriParams(['paymentId' => $paymentId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByPaymentId(
        string $paymentId,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}',
            path: new UriParams(['paymentId' => $paymentId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByPaymentId(
        string $paymentId,
        Patch $body,
        ?Connector $connector = null,
    ): PatchResponse200 {
        return self::call(
            method: Methods::PATCH,
            uri: '/payments/{paymentId}',
            path: new UriParams(['paymentId' => $paymentId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PatchResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
