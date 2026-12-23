<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{
    CreatePaymentBody, CreatePaymentResponse201, GetPaymentResponse200, PaymentList, UpdatePaymentBody,
    UpdatePaymentResponse200
};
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
        CreatePaymentBody $body,
        ?Connector $connector = null,
    ): CreatePaymentResponse201 {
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
            responses: [201 => CreatePaymentResponse201::class],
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
    ): GetPaymentResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}',
            path: new UriParams(['paymentId' => $paymentId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetPaymentResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByPaymentId(
        string $paymentId,
        UpdatePaymentBody $body,
        ?Connector $connector = null,
    ): UpdatePaymentResponse200 {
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
            responses: [200 => UpdatePaymentResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
