<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Payment;

final class LinkList extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Embedded6 $_embedded;
    public \MollieSDK\DTOs\Link2 $_links;
    public int $count;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_embedded' => $value instanceof \stdClass ? $this->_embedded = new \MollieSDK\DTOs\Embedded6($value) : parent::assignMember($name, $value),
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link2($value) : parent::assignMember($name, $value),
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
