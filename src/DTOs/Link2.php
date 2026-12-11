<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link2 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $documentation;
    public ?\MollieSDK\DTOs\SelfDTO $next;
    public ?\MollieSDK\DTOs\SelfDTO $previous;
    public \MollieSDK\DTOs\SelfDTO $self;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'documentation' => $value instanceof \stdClass ? $this->documentation = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'next' => $value === null || $value instanceof \stdClass ? $this->next = $value === null ? null : new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'previous' => $value === null || $value instanceof \stdClass ? $this->previous = $value === null ? null : new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
