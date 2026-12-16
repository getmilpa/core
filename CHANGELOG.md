# Changelog

## [0.16.0](https://github.com/getmilpa/core/compare/v0.15.1...v0.16.0) (2026-12-16)


### Features

* **support:** add canonical RootResolver, SecretFiles, and CanonicalJson; deprecate inert attributes and legacy graph/migration classes ([#50](https://github.com/getmilpa/core/issues/50)) ([b7092ee](https://github.com/getmilpa/core/commit/b7092eecec230a66c38e3fb8f267f96fff78a290))

## [0.15.1](https://github.com/getmilpa/core/compare/v0.15.0...v0.15.1) (2026-12-15)


### Bug Fixes

* **briefing:** clarify PluginMetadata import and registerService in capability briefing ([#48](https://github.com/getmilpa/core/issues/48)) ([aac461b](https://github.com/getmilpa/core/commit/aac461b6999e333eb50e3fcc7f3e23c511a20983))

## [0.15.0](https://github.com/getmilpa/core/compare/v0.14.0...v0.15.0) (2026-12-14)


### Features

* upgrade capability briefing to micro-contract ([#46](https://github.com/getmilpa/core/issues/46)) ([448b49c](https://github.com/getmilpa/core/commit/448b49c4d7a3c0e7a9d84b58c5bdd862e4deefca))

## [0.14.0](https://github.com/getmilpa/core/compare/v0.13.0...v0.14.0) (2026-12-13)


### Features

* add AbstractPlugin base class and align PluginMetadata capability PHPDocs ([#43](https://github.com/getmilpa/core/issues/43)) ([d102c93](https://github.com/getmilpa/core/commit/d102c93293113a0d40780efe7f915f236ca639e5))

## [0.13.0](https://github.com/getmilpa/core/compare/v0.12.0...v0.13.0) (2026-11-04)


### Features

* Support\ShellArgument quotes a shell argument byte for byte, whatever the locale ([#34](https://github.com/getmilpa/core/issues/34)) ([1f3f9f0](https://github.com/getmilpa/core/commit/1f3f9f09fd727cd1f915f4a3249d6aef57a7606b))

## [0.12.0](https://github.com/getmilpa/core/compare/v0.11.0...v0.12.0) (2026-09-08)


### Features

* a package can list the events it dispatches without constructing its emitters ([#29](https://github.com/getmilpa/core/issues/29)) ([d9e09b4](https://github.com/getmilpa/core/commit/d9e09b43562442f32c6b65eb2b4f8ec5a233420d))

## [0.11.0](https://github.com/getmilpa/core/compare/v0.10.0...v0.11.0) (2026-09-08)


### Features

* events declare themselves — EventDeclaration and the DeclaredEvents contract ([#26](https://github.com/getmilpa/core/issues/26)) ([d0431c7](https://github.com/getmilpa/core/commit/d0431c7117e0ee59c9547da8ad52336472d76a93))

## [0.10.0](https://github.com/getmilpa/core/compare/v0.9.0...v0.10.0) (2026-08-28)


### Features

* **support:** Clock gains instant() beside now() — a DateTimeImmutable for domain runtimes ([#22](https://github.com/getmilpa/core/issues/22)) ([e1678c8](https://github.com/getmilpa/core/commit/e1678c8726bbed0a4f95738dfde8bd522531fb10))

## [0.9.0](https://github.com/getmilpa/core/compare/v0.8.0...v0.9.0) (2026-08-27)


### Features

* **support:** a Clock primitive — time as an input for deterministic replay ([#19](https://github.com/getmilpa/core/issues/19)) ([120157e](https://github.com/getmilpa/core/commit/120157efbda4b196908c9e533f79342df5857900))

## [0.7.1](https://github.com/getmilpa/core/compare/v0.7.0...v0.7.1) (2026-08-04)


### Bug Fixes

* **capability:** declara el contrato de cada id que provee ([f54a66d](https://github.com/getmilpa/core/commit/f54a66dbd5a0f40eb01057c61588632a1b1448a3))

## [0.7.0](https://github.com/getmilpa/core/compare/v0.6.1...v0.7.0) (2026-08-01)


### Features

* CapabilityMatcher — una sola ley de identidad de capacidad ([4c989da](https://github.com/getmilpa/core/commit/4c989da14ac1ede6e92a03638139884308a729cc))
* publicar Secret, SecretMissingException y TopologicalSorter ([c4c5deb](https://github.com/getmilpa/core/commit/c4c5debdae1a0c631b8ae96f1f906cf2e0a0aa2a))

## [0.6.1](https://github.com/getmilpa/core/compare/v0.6.0...v0.6.1) (2026-07-13)


### Features

* PluginMetadata sanctions rich capability records; attribution completes ([2c746b1](https://github.com/getmilpa/core/commit/2c746b1e3a9ca566d5011504958279f724a15987))

## [0.6.0](https://github.com/getmilpa/core/compare/v0.5.2...v0.6.0) (2026-07-12)


### ⚠ BREAKING CHANGES

* exclusive defaults to true — capability-spec §3.1 canon

### Bug Fixes

* exclusive defaults to true — capability-spec §3.1 canon ([25567fa](https://github.com/getmilpa/core/commit/25567fa8438b2ceb0bc1f29f198c683256ba9ec3))

## [0.5.2](https://github.com/getmilpa/core/compare/v0.5.1...v0.5.2) (2026-07-12)


### Bug Fixes

* open PluginDependencyException for subclassing ([609766e](https://github.com/getmilpa/core/commit/609766eb68ba8b885f618cf7262589d94a6a49d7))

## [0.5.1](https://github.com/getmilpa/core/compare/v0.5.0...v0.5.1) (2026-07-09)


### Features

* promote the lifecycle event VOs into Milpa\Events ([f202fe4](https://github.com/getmilpa/core/commit/f202fe43c006f485e72f0586faea0f4714ed06c7))


### Miscellaneous Chores

* release 0.5.1 ([0826f05](https://github.com/getmilpa/core/commit/0826f053d1c268ec4d39ec2c99ac18604db46554))

## [0.5.0](https://github.com/getmilpa/core/compare/v0.4.0...v0.5.0) (2026-07-08)


### ⚠ BREAKING CHANGES

* event interception seam — InterceptionSlot + stoppable dispatch contract

### Features

* event interception seam — InterceptionSlot + stoppable dispatch contract ([194e46b](https://github.com/getmilpa/core/commit/194e46b05917cd6a52607df9f108c16e500798df))

## [0.4.0](https://github.com/getmilpa/core/compare/v0.3.0...v0.4.0) (2026-07-08)


### ⚠ BREAKING CHANGES

* verification resolution seam + parametrized docs generator

### Features

* verification resolution seam + parametrized docs generator ([a8fbc9c](https://github.com/getmilpa/core/commit/a8fbc9cd8bcdb94ec032b029f921d0314acde164))

## [0.3.0](https://github.com/getmilpa/core/compare/v0.2.1...v0.3.0) (2026-07-07)


### ⚠ BREAKING CHANGES

* capability graph checker + honest contracts (autowiring MAY, async semantics, validating VOs)

### Features

* capability graph checker + honest contracts (autowiring MAY, async semantics, validating VOs) ([03ab027](https://github.com/getmilpa/core/commit/03ab027a0aed711465adf75edfd431d78156281d))

## [0.2.1](https://github.com/getmilpa/core/compare/v0.2.0...v0.2.1) (2026-07-07)


### Bug Fixes

* **docs:** footer credit color via design tokens + version detection on the docs site ([1dce204](https://github.com/getmilpa/core/commit/1dce2049ecc73e1645eda5a037316ed5ae24aa4a))

## 0.2.0 (2026-07-06)


### ⚠ BREAKING CHANGES

* update imports `Milpa\app\X` -> `Milpa\X`, e.g. `use Milpa\app\ValueObjects\SemanticVersion;` becomes `use Milpa\ValueObjects\SemanticVersion;`. No other API changes.

### Features

* flatten namespace Milpa\app\ -&gt; Milpa\, overhaul docs & README ([51860db](https://github.com/getmilpa/core/commit/51860db0e0671d4652c465d24b7a472c0759c643))
* milpa/core initial public release ([739eb51](https://github.com/getmilpa/core/commit/739eb5164799cd138416b56385377285c094cec1))


### Bug Fixes

* drop dead PHPStan ignore for UuidGenerator trait (export CI green) ([f8a2a27](https://github.com/getmilpa/core/commit/f8a2a278929c9630cc7f44b33b14fa2ae28fe01d))


### Miscellaneous Chores

* release 0.1.0 ([6b4bbef](https://github.com/getmilpa/core/commit/6b4bbef97e9b78aa924a71f35b7a99a8d897ffed))

## 0.1.0 (2026-07-05)


### Features

* milpa/core initial public release ([739eb51](https://github.com/getmilpa/core/commit/739eb5164799cd138416b56385377285c094cec1))


### Bug Fixes

* drop dead PHPStan ignore for UuidGenerator trait (export CI green) ([f8a2a27](https://github.com/getmilpa/core/commit/f8a2a278929c9630cc7f44b33b14fa2ae28fe01d))


### Miscellaneous Chores

* release 0.1.0 ([6b4bbef](https://github.com/getmilpa/core/commit/6b4bbef97e9b78aa924a71f35b7a99a8d897ffed))
