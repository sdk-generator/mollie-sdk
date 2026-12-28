<?php
declare(strict_types=1);

namespace MollieSDK\Api\Payments\ByPaymentId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\ChargebackList;
use \MollieSDK\DTOs\Payments\ByPaymentId\Chargebacks\ById\Get\Response200;
use \MollieSDK\Path\Payments\ByPaymentId\Chargebacks\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ChargebacksApi extends MollieSDK
{
    public static function getByPaymentId(
        string $paymentId,
        ?Connector $connector = null,
    ): ChargebackList {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/chargebacks',
            path: new UriParams(['paymentId' => $paymentId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ChargebackList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByPaymentIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/payments/{paymentId}/chargebacks/{id}',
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
}
