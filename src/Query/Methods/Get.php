<?php
declare(strict_types=1);

namespace MollieSDK\Query\Methods;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('amount[currency]')]
    public string $amountCurrency;

    #[Wire('amount[value]')]
    public string $amountValue;

    public string $billingCountry;

    public string $locale;

    public string $resource;
}
