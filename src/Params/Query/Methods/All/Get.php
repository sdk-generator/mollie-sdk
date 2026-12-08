<?php

declare(strict_types=1);

namespace MollieSDK\Params\Query\Methods\All;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'amount[currency]' => 'amountCurrency',
            'amount[value]' => 'amountValue',
            'include' => 'include_',
            'locale' => 'locale',
        ],
    ];

    protected const array SERIALIZATION = [
        'include' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'amount[currency]' => 'amountCurrency',
        'amount[value]' => 'amountValue',
        'include' => 'include_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'amountCurrency' => 'amount[currency]',
        'amountValue' => 'amount[value]',
        'include_' => 'include',
    ];

    protected const array VALIDATION = [
        'include_' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $amountCurrency;
    public ?string $amountValue;
    /** @var list<string>|null */
    public ?array $include_;
    public ?string $locale;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $include_
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $amountCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $amountValue = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $locale = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($amountCurrency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amountCurrency = $amountCurrency;
        }
        if ($amountValue !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amountValue = $amountValue;
        }
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
        }
        if ($locale !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->locale = $locale;
        }
        $this->validateLevel('request');
    }
}
