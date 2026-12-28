<?php
declare(strict_types=1);

namespace MollieSDK\Api\Payments\ByPaymentId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\{Refund, RefundList};
use \MollieSDK\DTOs\Payments\ByPaymentId\Refunds\Post;
use \MollieSDK\Path\Payments\ByPaymentId\Refunds\ByRefundId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RefundsApi extends MollieSDK
{
    public static function getByPaymentId(
        string $paymentId,
        ?Connector $connector = null,
    ): RefundList {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/refunds',
            path: new UriParams(['paymentId' => $paymentId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RefundList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByPaymentId(
        string $paymentId,
        Post $body,
        ?Connector $connector = null,
    ): Refund {
        return self::call(
            method: Methods::POST,
            uri: '/payments/{paymentId}/refunds',
            path: new UriParams(['paymentId' => $paymentId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Refund::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByPaymentIdAndRefundId(
        ByRefundId $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/payments/{paymentId}/refunds/{refundId}',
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

    public static function getByPaymentIdAndRefundId(
        ByRefundId $path,
        ?Connector $connector = null,
    ): Refund {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/refunds/{refundId}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Refund::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
