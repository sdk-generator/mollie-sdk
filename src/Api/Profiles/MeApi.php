<?php
declare(strict_types=1);

namespace MollieSDK\Api\Profiles;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Profiles\Me\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MeApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/profiles/me',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
