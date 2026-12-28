<?php
declare(strict_types=1);

namespace MollieSDK\Api\Profiles\Me\Methods\ByMethodId;

use \MollieSDK\MollieSDK;
use \MollieSDK\Path\Profiles\Me\Methods\ByMethodId\Issuers\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IssuersApi extends MollieSDK
{
    public static function deleteByMethodIdAndId(
        ById $path,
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
        ById $path,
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
