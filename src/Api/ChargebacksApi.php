<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\ChargebackList;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ChargebacksApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ChargebackList {
        return self::call(
            method: Methods::GET,
            uri: '/chargebacks',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ChargebackList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
