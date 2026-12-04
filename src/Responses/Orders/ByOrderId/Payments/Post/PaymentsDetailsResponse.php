<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\ByOrderId\Payments\Post;

final class PaymentsDetailsResponse extends \SDKGenerator\Runtime\DTO
{
    public string $bankAccount;
    public string $bankBic;
    public string $bankName;
    public string $billingEmail;
    public string $transferReference;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'bankAccount' => is_string($value) ? $this->bankAccount = $value : parent::assignMember($name, $value),
            'bankBic' => is_string($value) ? $this->bankBic = $value : parent::assignMember($name, $value),
            'bankName' => is_string($value) ? $this->bankName = $value : parent::assignMember($name, $value),
            'billingEmail' => is_string($value) ? $this->billingEmail = $value : parent::assignMember($name, $value),
            'transferReference' => is_string($value) ? $this->transferReference = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
