<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\MethodList;
use \MollieSDK\DTOs\Methods\ByMethodId\Get\Response200;
use \MollieSDK\Query\ListPaymentMethodsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MethodsApi extends MollieSDK
{
    public static function get(
        ?ListPaymentMethodsQuery $query = null,
        ?Connector $connector = null,
    ): MethodList {
        return self::call(
            method: Methods::GET,
            uri: '/methods',
            query: $query,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MethodList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByMethodId(
        string $methodId,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/methods/{methodId}',
            path: new UriParams(['methodId' => $methodId]),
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
