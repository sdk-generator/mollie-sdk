<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\ByOrderId\Payments\Post;

final class PaymentsLinksResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array PROPERTY_MAP = [
        'self' => 'self_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'self_' => 'self',
    ];

    public \MollieSDK\DTOs\SelfDTO $checkout;
    public \MollieSDK\DTOs\SelfDTO $dashboard;
    public \MollieSDK\DTOs\SelfDTO $documentation;
    public \MollieSDK\DTOs\SelfDTO $order;
    public \MollieSDK\DTOs\SelfDTO $payOnline;
    public \MollieSDK\DTOs\SelfDTO $self_;
    public \MollieSDK\DTOs\SelfDTO $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'checkout' => $value instanceof \stdClass ? $this->checkout = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'dashboard' => $value instanceof \stdClass ? $this->dashboard = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'documentation' => $value instanceof \stdClass ? $this->documentation = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'order' => $value instanceof \stdClass ? $this->order = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'payOnline' => $value instanceof \stdClass ? $this->payOnline = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self_ = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'status' => $value instanceof \stdClass ? $this->status = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
