# Changelog

## [0.5.0] — 2026-12-28

- **Breaking change.** Regenerate [all 61 operations](docs/OPERATIONS.md#operation-index) with SDK Generator 6.0.0. This release requires SDK Runtime 5, SDK Client 0.2 and Typed Array 2.
- Replace the previous configuration with `SDKRuntime\Connector` and import resources from `MollieSDK\Api`. See the [quick start](README.md#quick-start) and [upgrade notes](README.md#upgrading-from-040).
- Update [DTO imports](docs/OPERATIONS.md#dto-imports). Named types follow the schema and inline types follow the route.

## [0.4.0] — 2026-12-11

Regenerated with `sdk-generator` 4.0.0. The package requires `sdk-runtime` 3.x and `typed-array` 1.5 or later. Review the generated enum and collection names, and use named arguments for grouped path parameters. [Runtime migration](https://github.com/sdk-generator/sdk-runtime/blob/v3.0.0/docs/MIGRATING.md) · [Generated collections](https://github.com/sdk-generator/sdk-generator/blob/v4.0.0/docs/COLLECTIONS.md)

## [0.3.0] — 2026-12-08

Regenerated from the same API contract with sdk-generator 3.0.0 and requires `sdk-generator/sdk-runtime ^2.1.0`. Operations now take separate body, query, header and cookie arguments where the contract declares them. Review signatures and generated input classes when upgrading. The [input migration guide](https://github.com/sdk-generator/sdk-generator/blob/v3.0.0/docs/SEPARATE_INPUTS.md) lists the new locations and examples.

## [0.2.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`MollieSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `8778522`, which reads HAL lists as one model each: sdk-generator#114) on sdk-runtime ^1.16.0. Generated from Mollie's Postman collection (API key authentication), with the two changes listed in `contract/SOURCE.md`. Checked by static analysis (PHPStan at the maximum level) and by loading every class; not run against the live service (it needs an API key).
