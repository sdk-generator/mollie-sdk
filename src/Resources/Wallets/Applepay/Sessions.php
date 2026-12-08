<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Wallets\Applepay;

final class Sessions extends \MollieSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/wallets/applepay/sessions',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\Wallets\\Applepay\\Sessions\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Request Apple Pay Payment Session
     */
    public function post(\MollieSDK\DTOs\Wallets\Applepay\Sessions\Post $body): void
    {
        $this->executeInputs(self::operation(self::POST), body: $body);
        return;
    }
}
