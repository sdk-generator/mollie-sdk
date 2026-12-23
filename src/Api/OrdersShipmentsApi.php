<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{CreateShipmentBody, ListShipmentsResponse200, Shipment, Shipment2, UpdateShipmentBody};
use \MollieSDK\Path\IdOrderIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersShipmentsApi extends MollieSDK
{
    public static function getByOrderId(
        string $orderId,
        ?Connector $connector = null,
    ): ListShipmentsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}/shipments',
            path: new UriParams(['orderId' => $orderId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ListShipmentsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByOrderId(
        string $orderId,
        CreateShipmentBody $body,
        ?Connector $connector = null,
    ): Shipment {
        return self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/shipments',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Shipment::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByOrderIdAndId(
        IdOrderIdPath $path,
        ?Connector $connector = null,
    ): Shipment2 {
        return self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}/shipments/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Shipment2::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByOrderIdAndId(
        IdOrderIdPath $path,
        UpdateShipmentBody $body,
        ?Connector $connector = null,
    ): Shipment {
        return self::call(
            method: Methods::PATCH,
            uri: '/orders/{orderId}/shipments/{id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Shipment::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
