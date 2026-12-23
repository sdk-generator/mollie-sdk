<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\EnablePaymentMethodResponse201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ProfilesMeMethodsApi extends MollieSDK
{
    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/profiles/me/methods/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector),
        );
    }

    public static function postById(
        string $id,
        ?Connector $connector = null,
    ): EnablePaymentMethodResponse201 {
        return self::call(
            method: Methods::POST,
            uri: '/profiles/me/methods/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => EnablePaymentMethodResponse201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
