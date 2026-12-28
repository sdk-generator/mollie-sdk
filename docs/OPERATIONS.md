# Mollie SDK for PHP: operations

[All 61 operations](#operation-index) are available under `MollieSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Payments/Post.php) in this SDK.

```php
use \MollieSDK\DTOs\Payments\Post;
```

## Operation index

| Operation | HTTP | Path | Method under `MollieSDK\Api` |
| --- | --- | --- | --- |
| List chargebacks | GET | `/chargebacks` | [`ChargebacksApi::get()`](../src/Api/ChargebacksApi.php#L14) |
| List customers | GET | `/customers` | [`CustomersApi::get()`](../src/Api/CustomersApi.php#L18) |
| Create customer | POST | `/customers` | [`CustomersApi::post()`](../src/Api/CustomersApi.php#L34) |
| Delete customer | DELETE | `/customers/{customerId}` | [`CustomersApi::deleteByCustomerId()`](../src/Api/CustomersApi.php#L53) |
| Get customer | GET | `/customers/{customerId}` | [`CustomersApi::getByCustomerId()`](../src/Api/CustomersApi.php#L71) |
| Update customer | PATCH | `/customers/{customerId}` | [`CustomersApi::patchByCustomerId()`](../src/Api/CustomersApi.php#L89) |
| List mandates | GET | `/customers/{customerId}/mandates` | [`Customers\ByCustomerId\MandatesApi::getByCustomerId()`](../src/Api/Customers/ByCustomerId/MandatesApi.php#L18) |
| Create mandate | POST | `/customers/{customerId}/mandates` | [`Customers\ByCustomerId\MandatesApi::postByCustomerId()`](../src/Api/Customers/ByCustomerId/MandatesApi.php#L36) |
| Revoke mandate | DELETE | `/customers/{customerId}/mandates/{id}` | [`Customers\ByCustomerId\MandatesApi::deleteByCustomerIdAndId()`](../src/Api/Customers/ByCustomerId/MandatesApi.php#L57) |
| Get mandate | GET | `/customers/{customerId}/mandates/{id}` | [`Customers\ByCustomerId\MandatesApi::getByCustomerIdAndId()`](../src/Api/Customers/ByCustomerId/MandatesApi.php#L75) |
| List customer payments | GET | `/customers/{customerId}/payments` | [`Customers\ByCustomerId\PaymentsApi::getByCustomerId()`](../src/Api/Customers/ByCustomerId/PaymentsApi.php#L17) |
| Create customer payment | POST | `/customers/{customerId}/payments` | [`Customers\ByCustomerId\PaymentsApi::postByCustomerId()`](../src/Api/Customers/ByCustomerId/PaymentsApi.php#L35) |
| List subscription | GET | `/customers/{customerId}/subscriptions` | [`Customers\ByCustomerId\SubscriptionsApi::getByCustomerId()`](../src/Api/Customers/ByCustomerId/SubscriptionsApi.php#L19) |
| Create subscription | POST | `/customers/{customerId}/subscriptions` | [`Customers\ByCustomerId\SubscriptionsApi::postByCustomerId()`](../src/Api/Customers/ByCustomerId/SubscriptionsApi.php#L37) |
| Cancel subscription | DELETE | `/customers/{customerId}/subscriptions/{id}` | [`Customers\ByCustomerId\SubscriptionsApi::deleteByCustomerIdAndId()`](../src/Api/Customers/ByCustomerId/SubscriptionsApi.php#L58) |
| Get subscription | GET | `/customers/{customerId}/subscriptions/{id}` | [`Customers\ByCustomerId\SubscriptionsApi::getByCustomerIdAndId()`](../src/Api/Customers/ByCustomerId/SubscriptionsApi.php#L76) |
| Update subscription | PATCH | `/customers/{customerId}/subscriptions/{id}` | [`Customers\ByCustomerId\SubscriptionsApi::patchByCustomerIdAndId()`](../src/Api/Customers/ByCustomerId/SubscriptionsApi.php#L94) |
| List subscription payments | GET | `/customers/{customerId}/subscriptions/{subscriptionId}/payments` | [`Customers\ByCustomerId\Subscriptions\BySubscriptionId\PaymentsApi::getByCustomerIdAndSubscriptionId()`](../src/Api/Customers/ByCustomerId/Subscriptions/BySubscriptionId/PaymentsApi.php#L15) |
| List payment methods | GET | `/methods` | [`MethodsApi::get()`](../src/Api/MethodsApi.php#L17) |
| List all payment methods | GET | `/methods/all` | [`Methods\AllApi::get()`](../src/Api/Methods/AllApi.php#L15) |
| Get method | GET | `/methods/{methodId}` | [`MethodsApi::getByMethodId()`](../src/Api/MethodsApi.php#L35) |
| List orders | GET | `/orders` | [`OrdersApi::get()`](../src/Api/OrdersApi.php#L19) |
| Create order | POST | `/orders` | [`OrdersApi::post()`](../src/Api/OrdersApi.php#L35) |
| Cancel order | DELETE | `/orders/{orderId}` | [`OrdersApi::deleteByOrderId()`](../src/Api/OrdersApi.php#L54) |
| Get order | GET | `/orders/{orderId}` | [`OrdersApi::getByOrderId()`](../src/Api/OrdersApi.php#L72) |
| Update order | PATCH | `/orders/{orderId}` | [`OrdersApi::patchByOrderId()`](../src/Api/OrdersApi.php#L90) |
| Cancel order line | DELETE | `/orders/{orderId}/lines` | [`Orders\ByOrderId\LinesApi::deleteByOrderId()`](../src/Api/Orders/ByOrderId/LinesApi.php#L18) |
| Update order line | PATCH | `/orders/{orderId}/lines/{id}` | [`Orders\ByOrderId\LinesApi::patchByOrderIdAndId()`](../src/Api/Orders/ByOrderId/LinesApi.php#L39) |
| Create order payment | POST | `/orders/{orderId}/payments` | [`Orders\ByOrderId\PaymentsApi::postByOrderId()`](../src/Api/Orders/ByOrderId/PaymentsApi.php#L16) |
| Create order refund | POST | `/orders/{orderId}/refunds` | [`Orders\ByOrderId\RefundsApi::postByOrderId()`](../src/Api/Orders/ByOrderId/RefundsApi.php#L16) |
| List shipments | GET | `/orders/{orderId}/shipments` | [`Orders\ByOrderId\ShipmentsApi::getByOrderId()`](../src/Api/Orders/ByOrderId/ShipmentsApi.php#L19) |
| Create shipment | POST | `/orders/{orderId}/shipments` | [`Orders\ByOrderId\ShipmentsApi::postByOrderId()`](../src/Api/Orders/ByOrderId/ShipmentsApi.php#L37) |
| Get shipment | GET | `/orders/{orderId}/shipments/{id}` | [`Orders\ByOrderId\ShipmentsApi::getByOrderIdAndId()`](../src/Api/Orders/ByOrderId/ShipmentsApi.php#L58) |
| Update shipment | PATCH | `/orders/{orderId}/shipments/{id}` | [`Orders\ByOrderId\ShipmentsApi::patchByOrderIdAndId()`](../src/Api/Orders/ByOrderId/ShipmentsApi.php#L76) |
| List payment links | GET | `/payment-links` | [`PaymentLinksApi::get()`](../src/Api/PaymentLinksApi.php#L16) |
| Create payment link | POST | `/payment-links` | [`PaymentLinksApi::post()`](../src/Api/PaymentLinksApi.php#L37) |
| Get payment link | GET | `/payment-links/{id}` | [`PaymentLinksApi::getById()`](../src/Api/PaymentLinksApi.php#L56) |
| List payments | GET | `/payments` | [`PaymentsApi::get()`](../src/Api/PaymentsApi.php#L20) |
| Create payment | POST | `/payments` | [`PaymentsApi::post()`](../src/Api/PaymentsApi.php#L41) |
| Cancel payment | DELETE | `/payments/{paymentId}` | [`PaymentsApi::deleteByPaymentId()`](../src/Api/PaymentsApi.php#L60) |
| Get payment | GET | `/payments/{paymentId}` | [`PaymentsApi::getByPaymentId()`](../src/Api/PaymentsApi.php#L78) |
| Update payment | PATCH | `/payments/{paymentId}` | [`PaymentsApi::patchByPaymentId()`](../src/Api/PaymentsApi.php#L96) |
| List captures | GET | `/payments/{paymentId}/captures` | [`Payments\ByPaymentId\CapturesApi::getByPaymentId()`](../src/Api/Payments/ByPaymentId/CapturesApi.php#L19) |
| Create capture | POST | `/payments/{paymentId}/captures` | [`Payments\ByPaymentId\CapturesApi::postByPaymentId()`](../src/Api/Payments/ByPaymentId/CapturesApi.php#L37) |
| Get capture | GET | `/payments/{paymentId}/captures/{id}` | [`Payments\ByPaymentId\CapturesApi::getByPaymentIdAndId()`](../src/Api/Payments/ByPaymentId/CapturesApi.php#L58) |
| List payment chargebacks | GET | `/payments/{paymentId}/chargebacks` | [`Payments\ByPaymentId\ChargebacksApi::getByPaymentId()`](../src/Api/Payments/ByPaymentId/ChargebacksApi.php#L17) |
| Get payment chargeback | GET | `/payments/{paymentId}/chargebacks/{id}` | [`Payments\ByPaymentId\ChargebacksApi::getByPaymentIdAndId()`](../src/Api/Payments/ByPaymentId/ChargebacksApi.php#L35) |
| List payment refunds | GET | `/payments/{paymentId}/refunds` | [`Payments\ByPaymentId\RefundsApi::getByPaymentId()`](../src/Api/Payments/ByPaymentId/RefundsApi.php#L17) |
| Create payment refund | POST | `/payments/{paymentId}/refunds` | [`Payments\ByPaymentId\RefundsApi::postByPaymentId()`](../src/Api/Payments/ByPaymentId/RefundsApi.php#L35) |
| Cancel payment refund | DELETE | `/payments/{paymentId}/refunds/{refundId}` | [`Payments\ByPaymentId\RefundsApi::deleteByPaymentIdAndRefundId()`](../src/Api/Payments/ByPaymentId/RefundsApi.php#L56) |
| Get payment refund | GET | `/payments/{paymentId}/refunds/{refundId}` | [`Payments\ByPaymentId\RefundsApi::getByPaymentIdAndRefundId()`](../src/Api/Payments/ByPaymentId/RefundsApi.php#L74) |
| Get current profile | GET | `/profiles/me` | [`Profiles\MeApi::get()`](../src/Api/Profiles/MeApi.php#L14) |
| Disable payment method | DELETE | `/profiles/me/methods/{id}` | [`Profiles\Me\MethodsApi::deleteById()`](../src/Api/Profiles/Me/MethodsApi.php#L15) |
| Enable payment method | POST | `/profiles/me/methods/{id}` | [`Profiles\Me\MethodsApi::postById()`](../src/Api/Profiles/Me/MethodsApi.php#L33) |
| Disable payment method issuer | DELETE | `/profiles/me/methods/{methodId}/issuers/{id}` | [`Profiles\Me\Methods\ByMethodId\IssuersApi::deleteByMethodIdAndId()`](../src/Api/Profiles/Me/Methods/ByMethodId/IssuersApi.php#L13) |
| Enable payment method issuer | POST | `/profiles/me/methods/{methodId}/issuers/{id}` | [`Profiles\Me\Methods\ByMethodId\IssuersApi::postByMethodIdAndId()`](../src/Api/Profiles/Me/Methods/ByMethodId/IssuersApi.php#L31) |
| List refunds | GET | `/refunds` | [`RefundsApi::get()`](../src/Api/RefundsApi.php#L14) |
| List all subscription | GET | `/subscriptions` | [`SubscriptionsApi::get()`](../src/Api/SubscriptionsApi.php#L14) |
| List Terminals | GET | `/terminals` | [`TerminalsApi::get()`](../src/Api/TerminalsApi.php#L16) |
| Get Terminal | GET | `/terminals/{terminalId}` | [`TerminalsApi::getByTerminalId()`](../src/Api/TerminalsApi.php#L32) |
| Request Apple Pay Payment Session | POST | `/wallets/applepay/sessions` | [`Wallets\Applepay\SessionsApi::post()`](../src/Api/Wallets/Applepay/SessionsApi.php#L13) |
