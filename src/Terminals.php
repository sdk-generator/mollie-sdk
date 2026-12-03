<?php

declare(strict_types=1);

namespace MollieSDK;

final class Terminals extends \MollieSDK\MollieAPISDK
{
    /** GET /terminals [operationId: listTerminals] */
    /**
     * List Terminals
     */
    public static function get(): \MollieSDK\Responses\Terminals\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Terminals::class)->get();
    }

    /** GET /terminals/{terminalId} [operationId: getTerminal] */
    /**
     * Get Terminal
     */
    public static function getByTerminalId(string $terminalId): \MollieSDK\Responses\Terminals\ByTerminalId\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Terminals::class)->getByTerminalId($terminalId);
    }
}
