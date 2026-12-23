<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{GetTerminalResponse200, ListTerminalsResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TerminalsApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ListTerminalsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/terminals',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ListTerminalsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByTerminalId(
        string $terminalId,
        ?Connector $connector = null,
    ): GetTerminalResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/terminals/{terminalId}',
            path: new UriParams(['terminalId' => $terminalId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTerminalResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
