<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Terminals extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/terminals',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Terminals\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List Terminals
     */
    public function get(): \MollieSDK\Responses\Terminals\Get
    {
        /** @var \MollieSDK\Responses\Terminals\Get $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }

    private const array GET_BY_TERMINAL_ID = [
        'method' => 'GET',
        'path' => '/terminals/{terminalId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Terminals\\ByTerminalId\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get Terminal
     */
    public function getByTerminalId(string $terminalId): \MollieSDK\Responses\Terminals\ByTerminalId\Get
    {
        /** @var \MollieSDK\Responses\Terminals\ByTerminalId\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_TERMINAL_ID), path: ['terminalId' => $terminalId]);
        return $result;
    }
}
