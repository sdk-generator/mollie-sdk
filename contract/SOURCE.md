# Source of the contract

- **What:** `Postman Collections/Mollie_v2_API_-_APIKey_authentication.json` of <https://github.com/mollie/postman-collection>, commit `d399ad28bfb83583c1d7edff8a700335da8348d4` (2024-10-08). Mollie has deprecated this repository in favour of a collection on Postman Cloud.
- **Not copied here:** the collection is licensed under GPL-3.0, so it is not redistributed with this MIT SDK. Get it with the commands in `RELEASING.md`.
- **Changes made to a local copy before generating** (by `contract/prepare.php`):
  - the collection is named `Mollie API` (it is `Mollie v2 API - APIKey authentication`, which would name the SDK's facade `MollieV2APIAPIKeyAuthenticationSDK`);
  - the saved answer of *List subscription* is a single subscription in the published collection; the live API answers a HAL list, so the copy wraps that subscription in one (`count`, `_embedded.subscriptions`, `_links`).
- Nothing else is changed.
