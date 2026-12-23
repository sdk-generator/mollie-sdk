<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{CreateCustomerPaymentBody, CreateCustomerPaymentResponse201, PaymentList};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersPaymentsApi extends MollieSDK
{
    public static function getByCustomerId(
        string $customerId,
        ?Connector $connector = null,
    ): PaymentList {
        return self::call(
            method: Methods::GET,
            uri: '/customers/{customerId}/payments',
            path: new UriParams(['customerId' => $customerId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByCustomerId(
        string $customerId,
        CreateCustomerPaymentBody $body,
        ?Connector $connector = null,
    ): CreateCustomerPaymentResponse201 {
        return self::call(
            method: Methods::POST,
            uri: '/customers/{customerId}/payments',
            path: new UriParams(['customerId' => $customerId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => CreateCustomerPaymentResponse201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
