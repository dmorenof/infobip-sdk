# Changelog

## [0.4.0] - 2026-12-04

- Regenerated with SDK Generator 2.0.0 from Infobip Platform OpenAPI 3.275.0.
- **Breaking:** the previously deprecated voice IVR uploads (GET and POST) and voice masking audio upload (POST) were sunset on 2026-12-02 and removed from the provider's contract. The SDK no longer exposes the corresponding legacy facades. Migrate to the Calls files operations, `InfobipSDK\Calls\Resource1\Files::get()` and `Files::post()`, using their own request parameters and response DTOs.
- Review affected DTOs when upgrading. The ringless voicemail reports parameters no longer include `bulkId` or `messageId`; several other request and response shapes also changed.

## [0.3.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`InfobipSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.2.0] — 2026-12-03

Regenerated with sdk-generator 1.19.0 on `sdk-generator/sdk-runtime` `^1.16.0`: the anyOf/oneOf classes say which branch a value belongs to by its marks (JSON type, required members, members with a few fixed values) instead of carrying the schemas of the models they reach (73 classes, 13.9 → 13.4 MB). **Behavior change:** a declared discriminator with a known tag now decides on its own (before, a value that also satisfied another branch's whole schema was refused with «found 2»). In 27 oneOf unions no mark tells the branches apart (for example the CAMARA 401/403 errors, `SmsTextMessageContent`/`SmsBinaryMessageContent`, the subscription requests): before, any value matching two branches was refused; now it is read as the narrowest branch that declares every member it carries, or as the model the branches extend where there is one, and is refused, naming the branches, only when its members do not decide.

## [0.2.0] — 2026-12-03

Regenerated with sdk-generator 1.19.0 on `sdk-generator/sdk-runtime` `^1.16.0`: the anyOf/oneOf classes say which branch a value belongs to by its marks (JSON type, required members, members with a few fixed values) instead of carrying the schemas of the models they reach (73 classes, 13.9 → 13.4 MB). **Behavior change:** a declared discriminator with a known tag now decides on its own (before, a value that also satisfied another branch's whole schema was refused with «found 2»). In 27 oneOf unions no mark tells the branches apart (for example the CAMARA 401/403 errors, `SmsTextMessageContent`/`SmsBinaryMessageContent`, the subscription requests): before, any value matching two branches was refused; now it is read as the narrowest branch that declares every member it carries, or as the model the branches extend where there is one, and is refused, naming the branches, only when its members do not decide.

## [0.1.2] — 2026-12-03

New package name: `sdk-generator/infobip-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/infobip-sdk`. The package declares `replace: dmorenof/infobip-sdk`, and `dmorenof/infobip-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.1] — 2026-11-25

Regenerated with sdk-generator 1.15.4: every collection and map says what it holds in its PHPDoc, so static analysis knows the type of each item (iterating a collection no longer gives `mixed` at PHPStan max). Requires `dmorenof/sdk-runtime` `^1.14.1`. Nothing changes at run time.

## [0.1.0] — 2026-11-25

First version, generated with sdk-generator 1.15.2 on sdk-runtime 1.13.0 from the contract in `contract/`. Checked against the contract (generation, PHPStan at the maximum level, serialization of requests); not exercised against the live service.
