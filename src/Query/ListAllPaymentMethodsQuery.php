<?php
declare(strict_types=1);

namespace MollieSDK\Query;

use \MollieSDK\Collections\Strings;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class ListAllPaymentMethodsQuery extends QueryParams
{
    #[Wire('amount[currency]')]
    public string $amountCurrency;

    #[Wire('amount[value]')]
    public string $amountValue;

    public Strings $include;

    public string $locale;
}
