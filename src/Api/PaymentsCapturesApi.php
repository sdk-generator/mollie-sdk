<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{Capture, CreateCaptureBody, CreateCaptureResponse201, ListCapturesResponse200};
use \MollieSDK\Path\IdPaymentIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsCapturesApi extends MollieSDK
{
    public static function getByPaymentId(
        string $paymentId,
        ?Connector $connector = null,
    ): ListCapturesResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/captures',
            path: new UriParams(['paymentId' => $paymentId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ListCapturesResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByPaymentId(
        string $paymentId,
        CreateCaptureBody $body,
        ?Connector $connector = null,
    ): CreateCaptureResponse201 {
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
            responses: [201 => CreateCaptureResponse201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByPaymentIdAndId(
        IdPaymentIdPath $path,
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
