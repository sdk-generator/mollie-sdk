# Mollie SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/mollie-sdk.svg)](https://packagist.org/packages/sdk-generator/mollie-sdk)

**The Mollie payments API (v2) as typed PHP, generated from Mollie's own Postman collection.**

Payments, refunds, captures, chargebacks, customers, mandates, subscriptions, orders and shipments, payment links, methods, profiles and terminals of the [Mollie API](https://docs.mollie.com/reference/overview), with the API key sent for you.

> Unofficial. Not affiliated with, endorsed by or supported by Mollie B.V. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/mollie-sdk:^0.5.0"
```

## Quick start

List available payment methods using a Mollie test API key. Set `MOLLIE_API_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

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
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 61 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/mollie-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `MollieSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\MollieSDK\MollieSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

61 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `customers` | 17 |
| `payments` | 14 |
| `orders` | 13 |
| `profiles` | 5 |
| `methods` | 3 |
| `payment-links` | 3 |
| `terminals` | 2 |
| `chargebacks` | 1 |
| `refunds` | 1 |
| `subscriptions` | 1 |

## Good to know

- You need a Mollie account and an API key (Dashboard, Developers, API keys). Use the `test_` key while you try it: test payments move no money.
- A Postman collection shows examples, not a contract: fields are typed from the saved answers, and none is required. Mollie has deprecated this collection in favour of one on Postman Cloud, so newer API features are not in it (and Mollie now recommends the Payments API over the Orders API).
- Not run against the live service: it needs an API key. The SDK is checked by generation, PHPStan at the maximum level and loading every class.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.mollie.com/reference/overview)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
