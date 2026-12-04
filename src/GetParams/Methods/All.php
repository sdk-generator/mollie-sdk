<?php

declare(strict_types=1);

namespace MollieSDK\GetParams\Methods;

final class All extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'amount[currency]' => 'amountCurrency',
            'amount[value]' => 'amountValue',
            'include' => 'include_',
            'locale' => 'locale',
        ],
        'header' => [],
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
}
