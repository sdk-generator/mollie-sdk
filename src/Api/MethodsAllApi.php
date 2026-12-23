<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\MethodList;
use \MollieSDK\Query\ListAllPaymentMethodsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MethodsAllApi extends MollieSDK
{
    public static function get(
        ?ListAllPaymentMethodsQuery $query = null,
        ?Connector $connector = null,
    ): MethodList {
        return self::call(
            method: Methods::GET,
            uri: '/methods/all',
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
}
