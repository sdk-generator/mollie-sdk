<?php

declare(strict_types=1);

namespace MollieSDK\Params\Query\Methods;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'amount[currency]' => 'amountCurrency',
            'amount[value]' => 'amountValue',
            'billingCountry' => 'billingCountry',
            'locale' => 'locale',
            'resource' => 'resource',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'amount[currency]' => 'amountCurrency',
        'amount[value]' => 'amountValue',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'amountCurrency' => 'amount[currency]',
        'amountValue' => 'amount[value]',
    ];

    public ?string $amountCurrency;
    public ?string $amountValue;
    public ?string $billingCountry;
    public ?string $locale;
    public ?string $resource;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $amountCurrency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $amountValue = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $billingCountry = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $locale = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $resource = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($amountCurrency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amountCurrency = $amountCurrency;
        }
        if ($amountValue !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amountValue = $amountValue;
        }
        if ($billingCountry !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->billingCountry = $billingCountry;
        }
        if ($locale !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->locale = $locale;
        }
        if ($resource !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resource = $resource;
        }
        $this->validateLevel('request');
    }
}
