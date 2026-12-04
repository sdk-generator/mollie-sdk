<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\LinesItem;

final class LinesItemLinksResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $imageUrl;
    public \MollieSDK\DTOs\SelfDTO $productUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imageUrl' => $value instanceof \stdClass ? $this->imageUrl = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'productUrl' => $value instanceof \stdClass ? $this->productUrl = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
