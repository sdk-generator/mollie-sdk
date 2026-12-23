<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \MollieSDK\MollieSDK;
use \MollieSDK\Path\IdMethodIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProfilesMeMethodsIssuersApi extends MollieSDK
{
    public static function deleteByMethodIdAndId(
        IdMethodIdPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/profiles/me/methods/{methodId}/issuers/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => null],
            connector: self::connection($connector),
        );
    }

    public static function postByMethodIdAndId(
        IdMethodIdPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/profiles/me/methods/{methodId}/issuers/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => null],
            connector: self::connection($connector),
        );
    }
}
