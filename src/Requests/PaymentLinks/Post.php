<?php

declare(strict_types=1);

namespace MollieSDK\Requests\PaymentLinks;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Amount $amount;
    public string $description;
    public string $expiresAt;
    public string $redirectUrl;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
