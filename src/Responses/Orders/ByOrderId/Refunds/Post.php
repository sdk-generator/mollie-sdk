<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\ByOrderId\Refunds;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link8 $_links;
    public string $detail;
    public string $field;
    public int $status;
    public string $title;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link8($value) : parent::assignMember($name, $value),
            'detail' => is_string($value) ? $this->detail = $value : parent::assignMember($name, $value),
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'status' => is_int($value) ? $this->status = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
