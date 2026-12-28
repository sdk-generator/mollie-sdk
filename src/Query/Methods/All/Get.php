<?php
declare(strict_types=1);

namespace MollieSDK\Query\Methods\All;

use \MollieSDK\Collections\Strings;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('amount[currency]')]
    public string $amountCurrency;

    #[Wire('amount[value]')]
    public string $amountValue;

    public Strings $include;

    public string $locale;
}
