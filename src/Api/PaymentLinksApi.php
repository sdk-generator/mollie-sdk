<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{CreatePaymentLinkBody, PaymentLink, PaymentLinkList};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class PaymentLinksApi extends MollieSDK
{
    public static function get(
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): PaymentLinkList {
        $connector = self::connection($connector);
        /** @var PaymentLinkList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payment-links',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ['application/json' => PaymentLinkList::class, 'application/hal+json' => PaymentLinkList::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/hal+json'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreatePaymentLinkBody $body,
        ?Connector $connector = null,
    ): PaymentLink {
        return self::call(
            method: Methods::POST,
            uri: '/payment-links',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => PaymentLink::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): PaymentLink {
        return self::call(
            method: Methods::GET,
            uri: '/payment-links/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentLink::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
