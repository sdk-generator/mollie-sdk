<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Profiles\Me;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Responses\Profiles\Me\Get\MeLinksResponse $_links;
    public string $businessCategory;
    public int $categoryCode;
    public string $createdAt;
    public string $email;
    public string $id;
    public string $mode;
    public string $name;
    public string $phone;
    public string $resource;
    public string $status;
    public string $website;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessCategory' => is_string($value) ? $this->businessCategory = $value : parent::assignMember($name, $value),
            'categoryCode' => is_int($value) ? $this->categoryCode = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'phone' => is_string($value) ? $this->phone = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'website' => is_string($value) ? $this->website = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
