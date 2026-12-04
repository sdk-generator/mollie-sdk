<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Detail extends \SDKGenerator\Runtime\DTO
{
    public string $consumerAccount;
    public string $consumerBic;
    public string $consumerName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'consumerAccount' => is_string($value) ? $this->consumerAccount = $value : parent::assignMember($name, $value),
            'consumerBic' => is_string($value) ? $this->consumerBic = $value : parent::assignMember($name, $value),
            'consumerName' => is_string($value) ? $this->consumerName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
