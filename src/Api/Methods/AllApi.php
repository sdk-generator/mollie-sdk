<?php
declare(strict_types=1);

namespace MollieSDK\Api\Methods;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\MethodList;
use \MollieSDK\Query\Methods\All\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AllApi extends MollieSDK
{
    public static function get(
        ?Get $query = null,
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
