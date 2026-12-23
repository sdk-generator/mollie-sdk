<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\PaymentList;
use \MollieSDK\Path\CustomerIdSubscriptionIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CustomersSubscriptionsPaymentsApi extends MollieSDK
{
    public static function getByCustomerIdAndSubscriptionId(
        CustomerIdSubscriptionIdPath $path,
        ?Connector $connector = null,
    ): PaymentList {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/subscriptions/{subscriptionId}/payments',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
