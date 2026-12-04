<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Issuer extends \SDKGenerator\Runtime\DTO
{
    public string $id;
    public \MollieSDK\DTOs\Image $image;
    public string $name;
    public string $resource;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'image' => $value instanceof \stdClass ? $this->image = new \MollieSDK\DTOs\Image($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
