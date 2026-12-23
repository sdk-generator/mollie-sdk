<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\GetCurrentProfileResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProfilesMeApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetCurrentProfileResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/profiles/me',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetCurrentProfileResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
