<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Payments\ByPaymentId\Captures\Get;

final class CapturesEmbeddedResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Payments\ByPaymentId\Captures\Get\Embedded\EmbeddedCapturesCollection $captures;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'captures' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->captures = new \MollieSDK\Collections\Payments\ByPaymentId\Captures\Get\Embedded\EmbeddedCapturesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Capture::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
