# Changelog

# 0.8.1 (2026-12-29)

## Bug Fixes

- **boost:** align device session examples with the package API (#86, [cacb248](https://github.com/kirchdev/laravel-device-sessions/commit/cacb248df3f8581488468bc02c13465c2b8fb460)) [#71](https://github.com/kirchdev/laravel-device-sessions/issues/71)

## Documentation

- **device-sessions:** complete the device session guides and navigation (#88, [3e9d06b](https://github.com/kirchdev/laravel-device-sessions/commit/3e9d06be34eb456b47a9650b4b4ed9df580131b2)) [#51](https://github.com/kirchdev/laravel-device-sessions/issues/51)

# 0.8.0 (2026-12-29)

## Features

- **docs:** add the generated brand assets (#70, [92c1410](https://github.com/kirchdev/laravel-device-sessions/commit/92c141020f20287d9d45ebafad187ec11f827fb5))

## Bug Fixes

- **devices:** name an iPhone or iPad after iOS (#81, [76c47f8](https://github.com/kirchdev/laravel-device-sessions/commit/76c47f8b34f01d30265a229759f1e54f15a7b2ff))
- **auth:** issue expiring remember tokens with immutable dates (#82, [46e36f4](https://github.com/kirchdev/laravel-device-sessions/commit/46e36f463363c0261be7ec4cd1600d164511081f))
- **auth:** keep remember tokens in step with the session guard (#83, [ff01288](https://github.com/kirchdev/laravel-device-sessions/commit/ff01288ba33210b0922bab61b06143ebb7626a9d))

## Documentation

- link the package's ports to the other Laravel stacks (#63, [9ad2b2f](https://github.com/kirchdev/laravel-device-sessions/commit/9ad2b2f44ef57e4fb4f48e97db878b1032f1d389))
- correct the test fixture's key type in the agent instructions (#63, [560b6e6](https://github.com/kirchdev/laravel-device-sessions/commit/560b6e680894e91097cbd62127be8c846e16ebeb))
- name the frameworks Laravel for Go and Laravel for Rust (#68, [f58393a](https://github.com/kirchdev/laravel-device-sessions/commit/f58393af5feeb13a991740d0ce557fb9bddabaf5))

## [0.7.1](https://github.com/kirchDev/laravel-device-sessions/compare/v0.7.0...v0.7.1) (2026-11-25)


### Bug Fixes

* **auth:** bind a device token for users with a leftover remember_token ([7cc72ee](https://github.com/kirchDev/laravel-device-sessions/commit/7cc72ee85cef9079acbba5bc7203dbd7960cde74))
* **auth:** stamp the device as used on a remember-token login ([0749ba5](https://github.com/kirchDev/laravel-device-sessions/commit/0749ba57c845392aebc9dcbeab34d599958fcb9e))
* **ci:** run CI on pushes to main so the tests badge tracks main ([f0d1e0d](https://github.com/kirchDev/laravel-device-sessions/commit/f0d1e0dcb2568392cac5bac6e1382eee132b70e1))


### Documentation

* **readme:** correct the Pest version and the integration defaults ([f659909](https://github.com/kirchDev/laravel-device-sessions/commit/f659909acf7f43f1ce0c33c0ee64f4e8ac0f9b82))
* **readme:** drop the tagline echo and point contributors at CONTRIBUTING ([499ac72](https://github.com/kirchDev/laravel-device-sessions/commit/499ac72cce6cc76566bc00327757266eceed73b7))
* scaffold the concepts and guides pages ([01c5296](https://github.com/kirchDev/laravel-device-sessions/commit/01c5296a103b9361f3b5d1f651964b6b2dc1b9c2))
* slim the agent instructions and correct stale facts ([80b715e](https://github.com/kirchDev/laravel-device-sessions/commit/80b715e5aabc87b3409a1879e0d1d444a04c7db9))
* slim the contributing guide and target dev ([ee3d15a](https://github.com/kirchDev/laravel-device-sessions/commit/ee3d15ae8b74e9bfa06098583699e8045d54e04c))
* state the other-device-logout listener's real default ([490cf3f](https://github.com/kirchDev/laravel-device-sessions/commit/490cf3f9bbe6bacce238116b25b58c93d3d00655))
* state which rows the device timestamps are written to ([eef2e02](https://github.com/kirchDev/laravel-device-sessions/commit/eef2e02cc664edf4089f68a6be0735d5e3b062a9))

## [0.7.0](https://github.com/kirchDev/laravel-device-sessions/compare/v0.6.1...v0.7.0) (2026-10-12)


### ⚠ BREAKING CHANGES

* move to pnpm 12
* this repository now requires pnpm 12.

### Features

* **ci:** call the central workflow bodies instead of copying them ([be68715](https://github.com/kirchDev/laravel-device-sessions/commit/be6871527288e064023f6724fdd1c91d7b588b0e))


### Bug Fixes

* **ci:** pin the workflow bodies to v0.2.0 and drop paths-ignore ([c331cf8](https://github.com/kirchDev/laravel-device-sessions/commit/c331cf8f3b22c145f11b9d2b4b75121feed9479e))
* **ci:** pin the workflow bodies to v0.5.0 ([3c3a2f6](https://github.com/kirchDev/laravel-device-sessions/commit/3c3a2f64fd92a3d72f22d8c7f5cd3a4ab3f7fd15))
* **ci:** pin the workflow bodies to v0.7.0 ([d4fa083](https://github.com/kirchDev/laravel-device-sessions/commit/d4fa0836dc2622b64a00b021e24e1a493de3abaf))
* **config:** correct the codex policy match examples ([af5f621](https://github.com/kirchDev/laravel-device-sessions/commit/af5f6218282ccec234d2028c2c663934b569e4a6))


### Reverts

* go back to pnpm 11.25.0 ([055c899](https://github.com/kirchDev/laravel-device-sessions/commit/055c8999078c26e66ce06f765321c74923282365))


### Chores

* move to pnpm 12 ([2693bef](https://github.com/kirchDev/laravel-device-sessions/commit/2693bef21a548952f8b5b932a72123029c86c227))
* move to pnpm 12 ([d318662](https://github.com/kirchDev/laravel-device-sessions/commit/d3186628a22af88485b566dfb0f0b23c8d264a8e))

## [0.6.1](https://github.com/kirchDev/laravel-device-sessions/compare/v0.6.0...v0.6.1) (2026-09-01)


### Bug Fixes

* **boost:** separate the resolution rule from type declarations ([a313b62](https://github.com/kirchDev/laravel-device-sessions/commit/a313b627e3f8a4fe33999eafb26c03f57ec7b30b)), closes [#40](https://github.com/kirchDev/laravel-device-sessions/issues/40)
* **types:** make the device relation generic in the configured model ([062b7c8](https://github.com/kirchDev/laravel-device-sessions/commit/062b7c88b1e54d42f37aa506204bfbf560d1898c)), closes [#40](https://github.com/kirchDev/laravel-device-sessions/issues/40)

## [0.6.0](https://github.com/kirchDev/laravel-device-sessions/compare/v0.5.0...v0.6.0) (2026-09-01)


### Features

* **boost:** ship a core guideline and a device-sessions-development skill ([2146fa9](https://github.com/kirchDev/laravel-device-sessions/commit/2146fa9f2c17bd59aa582a16579523b35715f0bc)), closes [#36](https://github.com/kirchDev/laravel-device-sessions/issues/36)


### Bug Fixes

* **boost:** describe revocation as a stamp, not a delete ([2a6abb4](https://github.com/kirchDev/laravel-device-sessions/commit/2a6abb4fa9f60e14c12b8a71796bd7b6cf1e9ff9)), closes [#36](https://github.com/kirchDev/laravel-device-sessions/issues/36)


### Documentation

* **agents:** note the consumer-facing boost resources ([ceb734b](https://github.com/kirchDev/laravel-device-sessions/commit/ceb734b482d80b99aa3ce6f4ab4fe814fb72cf33)), closes [#36](https://github.com/kirchDev/laravel-device-sessions/issues/36)

## [0.5.0](https://github.com/kirchDev/laravel-device-sessions/compare/v0.4.0...v0.5.0) (2026-08-31)


### ⚠ BREAKING CHANGES

* **migrations:** KirchDev\DeviceSessions\Support\PackageMigrations is removed and DeviceSessionsServiceProvider now extends Spatie\LaravelPackageTools\PackageServiceProvider. Code that booted the provider by hand must call register() before boot(). The package's own migration filenames changed; consumers only ever see the published names, which are unchanged.

### Bug Fixes

* **deps:** require laravel-package-tools 1.93.1 for the migration reuse rule ([f469d40](https://github.com/kirchDev/laravel-device-sessions/commit/f469d40301b0ed804e8b152316e33576b6f3e990)), closes [#33](https://github.com/kirchDev/laravel-device-sessions/issues/33)


### Performance

* **migrations:** skip the publish map outside the console ([dd91d7d](https://github.com/kirchDev/laravel-device-sessions/commit/dd91d7dfc677600bd84e5e99d746fed73664e851)), closes [#33](https://github.com/kirchDev/laravel-device-sessions/issues/33)


### Refactor

* **migrations:** publish migrations through spatie/laravel-package-tools ([e164d2f](https://github.com/kirchDev/laravel-device-sessions/commit/e164d2f0849f2115c4805f9b50de3ac8a98d73cd))

## [0.4.0](https://github.com/kirchDev/laravel-device-sessions/compare/v0.3.0...v0.4.0) (2026-08-27)


### ⚠ BREAKING CHANGES

* **migrations:** the package's migration filenames changed. Consumers are unaffected — they only ever see the published names, which are generated.
* **migrations:** published migrations no longer carry the package's own filenames. A consumer who relied on the removed auto-load and never published must record the published copies as run before migrating; the README upgrade note carries the recipe.
* migrations are no longer auto-loaded. Consumers relying on the auto-load must run `php artisan vendor:publish --tag=device-sessions-migrations` before their next `migrate`. Anyone who had already published is unaffected.

### Features

* **migrations:** stamp published migrations at publish time ([61c1ce8](https://github.com/kirchDev/laravel-device-sessions/commit/61c1ce85f728515c77d73303319d5eeffb5c2402))
* publish migrations instead of auto-loading them ([bed21a4](https://github.com/kirchDev/laravel-device-sessions/commit/bed21a496f85f6da30c45af25dadcd5cc8bdf552)), closes [#27](https://github.com/kirchDev/laravel-device-sessions/issues/27)


### Bug Fixes

* **ci:** let the queue PR body wrap itself ([c878b37](https://github.com/kirchDev/laravel-device-sessions/commit/c878b37e53cadb29e3a5a9ffd26b19c3c25e1cdc))
* **ci:** read the Queue App PEM from this owner's own -ci mirror ([8023203](https://github.com/kirchDev/laravel-device-sessions/commit/8023203aa19cc4c173140c8b766992d6c35c4885))


### Documentation

* document the publish-only migration flow ([8dfb02e](https://github.com/kirchDev/laravel-device-sessions/commit/8dfb02ed28dc26d9afda1034b0a2c000158f2321)), closes [#27](https://github.com/kirchDev/laravel-device-sessions/issues/27)
* **migrations:** state the unpublished upgrade as a breaking change ([bc999a3](https://github.com/kirchDev/laravel-device-sessions/commit/bc999a38c7956a33a456b35682ad962968aa0376))


### Refactor

* **migrations:** move publish naming into PackageMigrations ([f89e7ca](https://github.com/kirchDev/laravel-device-sessions/commit/f89e7ca778b9f24950b30c70728684673d462075))
* **migrations:** name source migrations by sequence instead of date ([944b8a1](https://github.com/kirchDev/laravel-device-sessions/commit/944b8a1e800595a7fc14548b3f4ad061d1e5d098))

## [0.3.0](https://github.com/kirchDev/laravel-device-sessions/compare/v0.2.0...v0.3.0) (2026-07-26)


### Features

* route questions, ideas and possible bugs to the Discord forum ([72da365](https://github.com/kirchDev/laravel-device-sessions/commit/72da36536bea43428d11eaa2942bb4192c317196))


### Bug Fixes

* align dependabot labels to the stack: convention ([29e3d7f](https://github.com/kirchDev/laravel-device-sessions/commit/29e3d7f2c010ea25bc766359d3eae03dd0b31d91))
* align issue-template labels with the label catalog ([c90a880](https://github.com/kirchDev/laravel-device-sessions/commit/c90a88028425752c29be2c2092303caa815518e4))


### Documentation

* add AGENTS.md and sync agent instruction files ([b529a54](https://github.com/kirchDev/laravel-device-sessions/commit/b529a5429ed71a69c6f9a24b0e8b82a786bafc2a))

## [0.2.0](https://github.com/kirchDev/laravel-device-sessions/compare/v0.1.0...v0.2.0) (2026-05-30)


### Features

* add auth provider, middleware, listeners, Fortify bridge, and prune command ([e729c85](https://github.com/kirchDev/laravel-device-sessions/commit/e729c85ab6455756de5200679a83c6a181b84e15))
* add configuration and database migrations ([8359171](https://github.com/kirchDev/laravel-device-sessions/commit/8359171bfe76f39feb830e9fcef020193b0876ba))
* add currentDevice helpers and centralize current-device resolution ([4f8b3be](https://github.com/kirchDev/laravel-device-sessions/commit/4f8b3befedaed617e439d17ae90d896712d81bae))
* add device lifecycle actions and the DeviceTouched event ([4110fa1](https://github.com/kirchDev/laravel-device-sessions/commit/4110fa131966c2ec5845666f2024bea8e317cf47))
* add models, enums, and key/session traits ([557a0ed](https://github.com/kirchDev/laravel-device-sessions/commit/557a0ed5432dc70e37027f023e1b5e9fddff4f83))
* add overridable contracts and default implementations ([d6ac164](https://github.com/kirchDev/laravel-device-sessions/commit/d6ac1642ce25f49660ebcc17c1be0eda033f5914))
* register the device-sessions service provider ([ee432ff](https://github.com/kirchDev/laravel-device-sessions/commit/ee432ffaa28dadb14b54bd06e6171efc2b57c628))
* support configurable remember-token expiry ([526824d](https://github.com/kirchDev/laravel-device-sessions/commit/526824d5ee355c8f6e3fcba368f298cba2165728))


### Performance

* bulk revoke-other-devices and chunked device pruning ([b3c4b25](https://github.com/kirchDev/laravel-device-sessions/commit/b3c4b25d29b7c5553a29963b43c47890e2566a4e))


### Documentation

* add README ([2847276](https://github.com/kirchDev/laravel-device-sessions/commit/28472760ce1176b18fe09ef5829d7a8d02c9b5bc))
* compact README landing view ([adfb4af](https://github.com/kirchDev/laravel-device-sessions/commit/adfb4afbb7667906cf5076abfb6e57e38107cf40))
