<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\SubscriptionList;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SubscriptionsApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): SubscriptionList {
        return self::call(
            method: Methods::GET,
            uri: '/subscriptions',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
