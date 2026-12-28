# Source of the contract

- **What:** `Postman Collections/Mollie_v2_API_-_APIKey_authentication.json` of <https://github.com/mollie/postman-collection>, commit `d399ad28bfb83583c1d7edff8a700335da8348d4` (2024-10-08). Mollie has deprecated this repository in favour of a collection on Postman Cloud.
- **Not copied here:** the collection is licensed under GPL-3.0, so it is not redistributed with this MIT SDK. Get it with the commands in `RELEASING.md`.
- **Changes made to a local copy before generating** (by `contract/prepare.php`):
  - the collection is named `Mollie API` (it is `Mollie v2 API - APIKey authentication`, which would name the SDK's facade `MollieV2APIAPIKeyAuthenticationSDK`);
  - the saved answer of *List subscription* is a single subscription in the published collection; the live API answers a HAL list, so the copy wraps that subscription in one (`count`, `_embedded.subscriptions`, `_links`).
- Nothing else is changed.

## Operation coverage

The 62 saved requests describe 61 distinct method and path pairs. `List order refunds` points to the same payment refunds path as `List payment refunds`. The separate [order refunds GET](https://docs.mollie.com/reference/list-order-refunds-1) is deprecated and absent from the collection. The [public OpenAPI document](https://github.com/mollie/openapi/blob/main/specs.yaml) and this snapshot cover different sets of operations. Review the order endpoints before changing sources.
