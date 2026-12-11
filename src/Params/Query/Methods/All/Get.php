<?php

declare(strict_types=1);

namespace MollieSDK\Params\Query\Methods\All;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const array SERIALIZATION = [
        'include' => 'multi',
    ];

    protected const array VALIDATION = [
        'include' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    #[\SDKGenerator\Runtime\Wire('amount[currency]')]
    public ?string $amountCurrency;
    #[\SDKGenerator\Runtime\Wire('amount[value]')]
    public ?string $amountValue;
    /** @var list<string>|null */
    public ?array $include;
    public ?string $locale;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $include
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $amountCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $amountValue = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $include = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $locale = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($amountCurrency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amountCurrency = $amountCurrency;
        }
        if ($amountValue !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amountValue = $amountValue;
        }
        if ($include !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include = $include;
        }
        if ($locale !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->locale = $locale;
        }
        $this->validateLevel('request');
    }
}
