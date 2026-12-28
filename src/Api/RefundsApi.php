<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\RefundList;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RefundsApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): RefundList {
        return self::call(
            method: Methods::GET,
            uri: '/refunds',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RefundList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
