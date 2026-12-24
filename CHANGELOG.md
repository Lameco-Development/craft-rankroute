# Changelog

## [1.0.0](https://github.com/Lameco-Development/craft-rankroute/compare/0.3.0...1.0.0) (2026-12-24)


### ⚠ BREAKING CHANGES

* the action paths of the old plugins no longer work. Change the URLs in every client before updating: /actions/_craft-entry-optimizer/optimized-entry becomes /actions/rankroute/optimizer/status, /actions/_craft-entry-optimizer/optimized-entry/export becomes /actions/rankroute/optimizer/export, /actions/_craft-entry-optimizer/optimized-entry/import becomes /actions/rankroute/optimizer/import, and /actions/_craft-seo-import/api/import becomes /actions/rankroute/seo/import.

### Features

* remove the legacy action paths ([f8d8351](https://github.com/Lameco-Development/craft-rankroute/commit/f8d8351848e3ba1b78cb53f9f9398a7858734956))

## [0.3.0](https://github.com/Lameco-Development/craft-rankroute/compare/0.2.0...0.3.0) (2026-11-04)


### Features

* taal van de site in text/export en nieuw endpoint text/sites ([#20](https://github.com/Lameco-Development/craft-rankroute/issues/20)) ([68f0d82](https://github.com/Lameco-Development/craft-rankroute/commit/68f0d828c41f6f585292b3403575c238589776d4))

## [0.2.0](https://github.com/Lameco-Development/craft-rankroute/compare/0.1.1...0.2.0) (2026-09-26)


### Features

* text/templates lists the kinds of page a new page can be copied from ([#18](https://github.com/Lameco-Development/craft-rankroute/issues/18)) ([6e31db2](https://github.com/Lameco-Development/craft-rankroute/commit/6e31db2659895c9539c73ec06f4cfeac24a5e764))

## [0.1.1](https://github.com/Lameco-Development/craft-rankroute/compare/0.1.0...0.1.1) (2026-09-25)


### Bug Fixes

* een geweigerde sleutel op de tekstflow is een 401, geen 404 ([#16](https://github.com/Lameco-Development/craft-rankroute/issues/16)) ([7114523](https://github.com/Lameco-Development/craft-rankroute/commit/71145235670ba63006adda2d896d853be8fba932))

## [0.1.0](https://github.com/Lameco-Development/craft-rankroute/compare/0.0.1...0.1.0) (2026-09-23)


### Features

* tekstflow die alleen tekst exporteert en importeert ([#14](https://github.com/Lameco-Development/craft-rankroute/issues/14)) ([1b5e743](https://github.com/Lameco-Development/craft-rankroute/commit/1b5e7430757b84224c1b346f34e2400c5cf89b65))

## 0.0.1 (2026-09-15)


### Features

* bulk SEO meta import ported from craft-seo-import 1.0.4 ([#9](https://github.com/Lameco-Development/craft-rankroute/issues/9)) ([1c960a4](https://github.com/Lameco-Development/craft-rankroute/commit/1c960a43cb29ecc917aecf4d36d325a2e472e8f5))
* optimizer export and import ported from craft-entry-optimizer 1.0.7 ([#8](https://github.com/Lameco-Development/craft-rankroute/issues/8)) ([f869353](https://github.com/Lameco-Development/craft-rankroute/commit/f86935301a19d83889aca346d7f0f5db6da014ee))
* plugin skeleton, API-key auth and legacy action aliases ([#7](https://github.com/Lameco-Development/craft-rankroute/issues/7)) ([467f8d1](https://github.com/Lameco-Development/craft-rankroute/commit/467f8d1134ffcdc69898d9691626fb3c02f2ee54))


### Miscellaneous Chores

* bootstrap plugin skeleton, test harness, CI and decision records ([c50731f](https://github.com/Lameco-Development/craft-rankroute/commit/c50731f8ef0901af0060b5be39cbfc82b77e93ed))

## Changelog
