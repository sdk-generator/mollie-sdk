# Changelog

## [0.2.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`MollieSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `8778522`, which reads HAL lists as one model each: sdk-generator#114) on sdk-runtime ^1.16.0. Generated from Mollie's Postman collection (API key authentication), with the two changes listed in `contract/SOURCE.md`. Checked by static analysis (PHPStan at the maximum level) and by loading every class; not run against the live service (it needs an API key).
