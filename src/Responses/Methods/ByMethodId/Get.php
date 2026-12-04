<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Methods\ByMethodId;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link5 $_links;
    public string $description;
    public string $id;
    public \MollieSDK\DTOs\Image $image;
    public \MollieSDK\Collections\Embedded2\MethodsItem\IssuersCollection $issuers;
    public \MollieSDK\DTOs\Amount $maximumAmount;
    public \MollieSDK\DTOs\Amount $minimumAmount;
    public \MollieSDK\Collections\Methods\ByMethodId\Get\ByMethodIdPricingCollection $pricing;
    public string $resource;
    public string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link5($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'image' => $value instanceof \stdClass ? $this->image = new \MollieSDK\DTOs\Image($value) : parent::assignMember($name, $value),
            'issuers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->issuers = new \MollieSDK\Collections\Embedded2\MethodsItem\IssuersCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Issuer::class)) : parent::assignMember($name, $value),
            'maximumAmount' => $value instanceof \stdClass ? $this->maximumAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'minimumAmount' => $value instanceof \stdClass ? $this->minimumAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
