<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded2;

final class MethodsDTO extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link4 $_links;
    public string $description;
    public string $id;
    public \MollieSDK\DTOs\Image $image;
    public \MollieSDK\Collections\Embedded2\MethodsItem\IssuersCollection $issuers;
    public ?\MollieSDK\DTOs\Amount $maximumAmount;
    public \MollieSDK\DTOs\Amount $minimumAmount;
    public \MollieSDK\Collections\Embedded2\MethodsItem\PricingCollection $pricing;
    public string $resource;
    public ?string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link4($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'image' => $value instanceof \stdClass ? $this->image = new \MollieSDK\DTOs\Image($value) : parent::assignMember($name, $value),
            'issuers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->issuers = new \MollieSDK\Collections\Embedded2\MethodsItem\IssuersCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Issuer::class)) : parent::assignMember($name, $value),
            'maximumAmount' => $value === null || $value instanceof \stdClass ? $this->maximumAmount = $value === null ? null : new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'minimumAmount' => $value instanceof \stdClass ? $this->minimumAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'status' => $value === null || is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
