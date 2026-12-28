<?php
declare(strict_types=1);

namespace MollieSDK\Api\Payments\ByPaymentId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Capture;
use \MollieSDK\DTOs\Payments\ByPaymentId\Captures\Post;
use \MollieSDK\DTOs\Payments\ByPaymentId\Captures\Get\Response200;
use \MollieSDK\DTOs\Payments\ByPaymentId\Captures\Post\Response201;
use \MollieSDK\Path\Payments\ByPaymentId\Captures\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CapturesApi extends MollieSDK
{
    public static function getByPaymentId(
        string $paymentId,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/captures',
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

    public static function postByPaymentId(
        string $paymentId,
        Post $body,
        ?Connector $connector = null,
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/payments/{paymentId}/captures',
            path: new UriParams(['paymentId' => $paymentId]),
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

    public static function getByPaymentIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): Capture {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/captures/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Capture::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
