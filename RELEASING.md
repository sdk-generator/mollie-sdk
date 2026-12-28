# Releasing Mollie SDK

**Status:** the root `VERSION` file records the release version.

- Package: https://packagist.org/packages/sdk-generator/mollie-sdk
- Default branch: `master` (to be protected, with the required checks `test` and `validate`)
- PHP: `>=8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source description: see `contract/SOURCE.md` for where it comes from and what was corrected
- Automated tests do not call the live service.

## Requirements

- Generate `src/` with [SDK Generator 6.0.0](https://github.com/sdk-generator/sdk-generator/tree/v6.0.0) from the pinned contract. Confirm that `sdk-generator/sdk-runtime ^5.0`, `sdk-generator/sdk-client ^0.2.0` and `sdk-generator/typed-array ^2.0` are available from Packagist.

## Regenerating

```bash
git clone https://github.com/mollie/postman-collection mollie && git -C mollie checkout d399ad28bfb83583c1d7edff8a700335da8348d4
php contract/prepare.php "mollie/Postman Collections/Mollie_v2_API_-_APIKey_authentication.json" mollie.json
git clone --branch v6.0.0 --depth 1 https://github.com/sdk-generator/sdk-generator && (cd sdk-generator && composer install)
php sdk-generator/bin/generate-sdk.php mollie.json build MollieSDK sdk-generator/mollie-sdk
rm -rf src && cp -r build/src src
```

## Publishing

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.
The workflow `.github/workflows/release.yml` publishes **only after** a pull request that changes `VERSION` merges to `master`: it validates the manifest, installs dependencies, runs the syntax check and PHPUnit, audits dependencies, creates the immutable tag `vX.Y.Z` on that commit and publishes the GitHub Release. An existing tag is never moved.
