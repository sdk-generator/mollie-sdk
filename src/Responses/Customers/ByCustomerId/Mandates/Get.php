<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Customers\ByCustomerId\Mandates;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Responses\Customers\ByCustomerId\Mandates\Get\MandatesEmbeddedResponse $_embedded;
    public \MollieSDK\DTOs\Link2 $_links;
    public int $count;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link2($value) : parent::assignMember($name, $value),
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
