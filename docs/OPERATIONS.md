# Mollie SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Payments/Post.php) in this SDK.

```php
use \MollieSDK\DTOs\Payments\Post;
```

## Runtime 3 operation index

61 operations. Each is a static method of a facade class (`MollieSDK\...`); configure the SDK once with `MollieAPISDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| List chargebacks | GET | `/chargebacks` | `Chargebacks::get()` |
| List customers | GET | `/customers` | `Customers::get()` |
| Create customer | POST | `/customers` | `Customers::post()` |
| Delete customer | DELETE | `/customers/{customerId}` | `Customers::deleteByCustomerId()` |
| Get customer | GET | `/customers/{customerId}` | `Customers::getByCustomerId()` |
| Update customer | PATCH | `/customers/{customerId}` | `Customers::patchByCustomerId()` |
| List mandates | GET | `/customers/{customerId}/mandates` | `Customers\ByCustomerId\Mandates::get()` |
| Create mandate | POST | `/customers/{customerId}/mandates` | `Customers\ByCustomerId\Mandates::post()` |
| Revoke mandate | DELETE | `/customers/{customerId}/mandates/{id}` | `Customers\ByCustomerId\Mandates::deleteById()` |
| Get mandate | GET | `/customers/{customerId}/mandates/{id}` | `Customers\ByCustomerId\Mandates::getById()` |
| List customer payments | GET | `/customers/{customerId}/payments` | `Customers\ByCustomerId\Payments::get()` |
| Create customer payment | POST | `/customers/{customerId}/payments` | `Customers\ByCustomerId\Payments::post()` |
| List subscription | GET | `/customers/{customerId}/subscriptions` | `Customers\ByCustomerId\Subscriptions::get()` |
| Create subscription | POST | `/customers/{customerId}/subscriptions` | `Customers\ByCustomerId\Subscriptions::post()` |
| Cancel subscription | DELETE | `/customers/{customerId}/subscriptions/{id}` | `Customers\ByCustomerId\Subscriptions::deleteById()` |
| Get subscription | GET | `/customers/{customerId}/subscriptions/{id}` | `Customers\ByCustomerId\Subscriptions::getById()` |
| Update subscription | PATCH | `/customers/{customerId}/subscriptions/{id}` | `Customers\ByCustomerId\Subscriptions::patchById()` |
| List subscription payments | GET | `/customers/{customerId}/subscriptions/{subscriptionId}/payments` | `Customers\ByCustomerId\Subscriptions\BySubscriptionId\Payments::get()` |
| List payment methods | GET | `/methods` | `Methods::get()` |
| List all payment methods | GET | `/methods/all` | `Methods\All::get()` |
| Get method | GET | `/methods/{methodId}` | `Methods::getByMethodId()` |
| List orders | GET | `/orders` | `Orders::get()` |
| Create order | POST | `/orders` | `Orders::post()` |
| Cancel order | DELETE | `/orders/{orderId}` | `Orders::deleteByOrderId()` |
| Get order | GET | `/orders/{orderId}` | `Orders::getByOrderId()` |
| Update order | PATCH | `/orders/{orderId}` | `Orders::patchByOrderId()` |
| Cancel order line | DELETE | `/orders/{orderId}/lines` | `Orders\ByOrderId\Lines::delete()` |
| Update order line | PATCH | `/orders/{orderId}/lines/{id}` | `Orders\ByOrderId\Lines::patchById()` |
| Create order payment | POST | `/orders/{orderId}/payments` | `Orders\ByOrderId\Payments::post()` |
| Create order refund | POST | `/orders/{orderId}/refunds` | `Orders\ByOrderId\Refunds::post()` |
| List shipments | GET | `/orders/{orderId}/shipments` | `Orders\ByOrderId\Shipments::get()` |
| Create shipment | POST | `/orders/{orderId}/shipments` | `Orders\ByOrderId\Shipments::post()` |
| Get shipment | GET | `/orders/{orderId}/shipments/{id}` | `Orders\ByOrderId\Shipments::getById()` |
| Update shipment | PATCH | `/orders/{orderId}/shipments/{id}` | `Orders\ByOrderId\Shipments::patchById()` |
| List payment links | GET | `/payment-links` | `PaymentLinks::get()` |
| Create payment link | POST | `/payment-links` | `PaymentLinks::post()` |
| Get payment link | GET | `/payment-links/{id}` | `PaymentLinks::getById()` |
| List payments | GET | `/payments` | `Payments::get()` |
| Create payment | POST | `/payments` | `Payments::post()` |
| Cancel payment | DELETE | `/payments/{paymentId}` | `Payments::deleteByPaymentId()` |
| Get payment | GET | `/payments/{paymentId}` | `Payments::getByPaymentId()` |
| Update payment | PATCH | `/payments/{paymentId}` | `Payments::patchByPaymentId()` |
| List captures | GET | `/payments/{paymentId}/captures` | `Payments\ByPaymentId\Captures::get()` |
| Create capture | POST | `/payments/{paymentId}/captures` | `Payments\ByPaymentId\Captures::post()` |
| Get capture | GET | `/payments/{paymentId}/captures/{id}` | `Payments\ByPaymentId\Captures::getById()` |
| List payment chargebacks | GET | `/payments/{paymentId}/chargebacks` | `Payments\ByPaymentId\Chargebacks::get()` |
| Get payment chargeback | GET | `/payments/{paymentId}/chargebacks/{id}` | `Payments\ByPaymentId\Chargebacks::getById()` |
| List payment refunds | GET | `/payments/{paymentId}/refunds` | `Payments\ByPaymentId\Refunds::get()` |
| Create payment refund | POST | `/payments/{paymentId}/refunds` | `Payments\ByPaymentId\Refunds::post()` |
| Cancel payment refund | DELETE | `/payments/{paymentId}/refunds/{refundId}` | `Payments\ByPaymentId\Refunds::deleteByRefundId()` |
| Get payment refund | GET | `/payments/{paymentId}/refunds/{refundId}` | `Payments\ByPaymentId\Refunds::getByRefundId()` |
| Get current profile | GET | `/profiles/me` | `Profiles\Me::get()` |
| Disable payment method | DELETE | `/profiles/me/methods/{id}` | `Profiles\Me\Methods::deleteById()` |
| Enable payment method | POST | `/profiles/me/methods/{id}` | `Profiles\Me\Methods::postById()` |
| Disable payment method issuer | DELETE | `/profiles/me/methods/{methodId}/issuers/{id}` | `Profiles\Me\Methods\ByMethodId\Issuers::deleteById()` |
| Enable payment method issuer | POST | `/profiles/me/methods/{methodId}/issuers/{id}` | `Profiles\Me\Methods\ByMethodId\Issuers::postById()` |
| List refunds | GET | `/refunds` | `Refunds::get()` |
| List all subscription | GET | `/subscriptions` | `Subscriptions::get()` |
| List Terminals | GET | `/terminals` | `Terminals::get()` |
| Get Terminal | GET | `/terminals/{terminalId}` | `Terminals::getByTerminalId()` |
| Request Apple Pay Payment Session | POST | `/wallets/applepay/sessions` | `Wallets\Applepay\Sessions::post()` |
