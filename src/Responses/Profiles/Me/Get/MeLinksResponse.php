<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Profiles\Me\Get;

final class MeLinksResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array PROPERTY_MAP = [
        'self' => 'self_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'self_' => 'self',
    ];

    public \MollieSDK\DTOs\SelfDTO $chargebacks;
    public \MollieSDK\DTOs\SelfDTO $checkoutPreviewUrl;
    public \MollieSDK\DTOs\SelfDTO $dashboard;
    public \MollieSDK\DTOs\SelfDTO $documentation;
    public \MollieSDK\DTOs\SelfDTO $methods;
    public \MollieSDK\DTOs\SelfDTO $payments;
    public \MollieSDK\DTOs\SelfDTO $refunds;
    public \MollieSDK\DTOs\SelfDTO $self_;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'chargebacks' => $value instanceof \stdClass ? $this->chargebacks = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'checkoutPreviewUrl' => $value instanceof \stdClass ? $this->checkoutPreviewUrl = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'dashboard' => $value instanceof \stdClass ? $this->dashboard = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'documentation' => $value instanceof \stdClass ? $this->documentation = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'methods' => $value instanceof \stdClass ? $this->methods = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'payments' => $value instanceof \stdClass ? $this->payments = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'refunds' => $value instanceof \stdClass ? $this->refunds = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self_ = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
