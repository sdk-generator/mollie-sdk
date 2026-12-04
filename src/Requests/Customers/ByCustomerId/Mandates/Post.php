<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Customers\ByCustomerId\Mandates;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public string $consumerAccount;
    public string $consumerBic;
    public string $consumerName;
    public string $mandateReference;
    public string $method;
    public string $signatureDate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'consumerAccount' => is_string($value) ? $this->consumerAccount = $value : parent::assignMember($name, $value),
            'consumerBic' => is_string($value) ? $this->consumerBic = $value : parent::assignMember($name, $value),
            'consumerName' => is_string($value) ? $this->consumerName = $value : parent::assignMember($name, $value),
            'mandateReference' => is_string($value) ? $this->mandateReference = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'signatureDate' => is_string($value) ? $this->signatureDate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
