<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \MollieSDK\Api\MethodsApi;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;

$key = getenv('MOLLIE_API_KEY') ?: throw new RuntimeException('Set MOLLIE_API_KEY.');
$connector = new Connector(
    MethodsApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['bearerAuth' => new Bearer($key)]),
);

$methods = MethodsApi::get(connector: $connector);
echo $methods->count, " payment methods\n";
