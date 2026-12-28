<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Terminals\ByTerminalId\Get\Response200 as GetResponse200;
use \MollieSDK\DTOs\Terminals\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TerminalsApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/terminals',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByTerminalId(
        string $terminalId,
        ?Connector $connector = null,
    ): GetResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/terminals/{terminalId}',
            path: new UriParams(['terminalId' => $terminalId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
