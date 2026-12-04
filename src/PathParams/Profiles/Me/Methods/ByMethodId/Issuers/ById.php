<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Profiles\Me\Methods\ByMethodId\Issuers;

final class ById extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'methodId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
            'methodId' => 'methodId',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $id;
    public string $methodId;
}
