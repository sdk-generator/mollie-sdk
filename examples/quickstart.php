<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use MollieSDK\Configuration;
use MollieSDK\DTOs\Amount;
use MollieSDK\Methods;
use MollieSDK\MollieAPISDK;
use MollieSDK\Payments;
use MollieSDK\Requests\Payments\Post as NewPayment;
use SDKGenerator\Runtime\Security\SecurityCredentials;

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials(['bearerAuth' => getenv('MOLLIE_API_KEY') ?: 'test_...']);
MollieAPISDK::configure($configuration);

foreach (Methods::get()->_embedded->methods as $method) {
    echo $method->id, ': ', $method->description, "\n";
}

$amount = new Amount();
$amount->currency = 'EUR';
$amount->value = '10.00';
$request = new NewPayment();
$request->amount = $amount;
$request->description = 'Order #12345';
$request->redirectUrl = 'https://example.com/return';
$payment = Payments::post($request);
echo $payment->id, ' ', $payment->status, ' ', $payment->_links->checkout->href, "\n";
