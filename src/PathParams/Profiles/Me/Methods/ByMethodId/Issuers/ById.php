<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Profiles\Me\Methods\ByMethodId\Issuers;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'methodId',
    ];

    public string $id;
    public string $methodId;

    public function __construct(string $id, string $methodId)
    {
        $this->id = $id;
        $this->methodId = $methodId;
        $this->validateLevel('request');
    }
}
