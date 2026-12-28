<?php
declare(strict_types=1);

namespace MollieSDK\Api\Profiles\Me;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Profiles\Me\Methods\ById\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MethodsApi extends MollieSDK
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
    ): Response201 {
        return self::call(
            method: Methods::POST,
            uri: '/profiles/me/methods/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
