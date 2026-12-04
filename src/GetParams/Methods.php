<?php

declare(strict_types=1);

namespace MollieSDK\GetParams;

final class Methods extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'amount[currency]' => 'amountCurrency',
            'amount[value]' => 'amountValue',
            'billingCountry' => 'billingCountry',
            'locale' => 'locale',
            'resource' => 'resource',
        ],
        'header' => [],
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
}
