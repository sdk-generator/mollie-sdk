<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Payments\Post;

final class PaymentsDetailsResponse extends \SDKGenerator\Runtime\DTO
{
    public string $consumerAccount;
    public string $consumerBic;
    public string $consumerName;
    public string $creditorIdentifier;
    public string $dueDate;
    public \MollieSDK\DTOs\QrCode $qrCode;
    public \MollieSDK\DTOs\Billing\Address $shippingAddress;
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
            'qrCode' => $value instanceof \stdClass ? $this->qrCode = new \MollieSDK\DTOs\QrCode($value) : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \MollieSDK\DTOs\Billing\Address($value) : parent::assignMember($name, $value),
            'signatureDate' => is_string($value) ? $this->signatureDate = $value : parent::assignMember($name, $value),
            'transferReference' => is_string($value) ? $this->transferReference = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
