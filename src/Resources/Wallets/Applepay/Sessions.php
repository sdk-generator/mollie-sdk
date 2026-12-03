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
            'type' => '\\MollieSDK\\Requests\\Wallets\\Applepay\\Sessions\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Request Apple Pay Payment Session
     */
    public function post(\MollieSDK\Requests\Wallets\Applepay\Sessions\Post $payload): void
    {
        $this->executeBody(self::operation(self::POST), $payload);
        return;
    }
}
