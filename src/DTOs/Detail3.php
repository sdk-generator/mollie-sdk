<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Detail3 extends \SDKGenerator\Runtime\DTO
{
    public string $consumerAccount;
    public string $consumerBic;
    public string $consumerName;
    public string $creditorIdentifier;
    public string $dueDate;
    public string $signatureDate;
    public string $transferReference;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'consumerAccount' => is_string($value) ? $this->consumerAccount = $value : parent::assignMember($name, $value),
            'consumerBic' => is_string($value) ? $this->consumerBic = $value : parent::assignMember($name, $value),
            'consumerName' => is_string($value) ? $this->consumerName = $value : parent::assignMember($name, $value),
            'creditorIdentifier' => is_string($value) ? $this->creditorIdentifier = $value : parent::assignMember($name, $value),
            'dueDate' => is_string($value) ? $this->dueDate = $value : parent::assignMember($name, $value),
            'signatureDate' => is_string($value) ? $this->signatureDate = $value : parent::assignMember($name, $value),
            'transferReference' => is_string($value) ? $this->transferReference = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
