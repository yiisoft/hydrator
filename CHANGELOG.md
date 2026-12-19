# Yii Hydrator Change Log

## 1.7.1 under development

- no changes in this release.

## 1.7.0 December 19, 2026

- Chg #131: Deprecate the `..` range syntax in the `characters` parameter of `Trim`, `LeftTrim` and `RightTrim`
  attributes (@vjik)
- Chg #141: Replace Psalm with PHPStan (@dyaskur, @vjik)
- Enh #117: Explicitly import functions and constants in "use" section (@mspirkov)
- Enh #131: Add `multibyte` and `encoding` parameters to `Trim`, `LeftTrim`, `RightTrim` and `ToArrayOfStrings`
  attributes and their resolvers (@vjik)
- Enh #132: Exclude development files from the distribution archive (@vjik)
- Enh #142: Add PHP 8.6 support (@dyaskur)
- Bug #139: Add `EnumException` and throw it in `Hydrator::create()` when an enum is passed, which also prevents
  `HydratorTypeCaster` from hydrating enums from array input (@viktorprogger, @vjik)

## 1.6.3 December 16, 2025

- Enh #113: Add PHP 8.5 support (@vjik).

## 1.6.2 September 25, 2025

- Bug #111: Set property hook is no longer called during object hydration (@vjik)

## 1.6.1 August 08, 2025

- Bug #110: Support `public private(set)` properties in parent class (@vjik)

## 1.6.0 March 14, 2025

- New #63: Add nested mapping support via new `ObjectMap` class (@vjik)
- Chg #103: Change PHP constraint in `composer.json` to `8.1 - 8.4` (@vjik)
- Enh #99: Improve psalm annotation in `HydratorInterface::create()` method (@vjik)

## 1.5.0 September 17, 2024

- New #96: Add `EnumTypeCaster` (@vjik)
- Bug #95: Fix populating readonly properties from parent classes (@vjik)

## 1.4.0 August 23, 2024

- New #94: Add `ToArrayOfStrings` parameter attribute (@vjik)
- Enh #93: Add backed enumeration support to `Collection` (@vjik)

## 1.3.0 August 07, 2024

- New #49: Add `Collection` PHP attribute (@arogachev)
- New #49: Add hydrator dependency and `withHydrator()` method to `ParameterAttributesHandler` (@arogachev)
- New #49: Add hydrator dependency and `getHydrator()` method to `ParameterAttributeResolveContext` (@arogachev)
- Enh #85: Allow to hydrate non-initialized readonly properties (@vjik)

## 1.2.0 April 03, 2024

- New #77: Add `ToDateTime` parameter attribute (@vjik)
- New #79: Add `Trim`, `LeftTrim` and `RightTrim` parameter attributes (@vjik)
- Enh #76: Raise the minimum version of PHP to 8.1 (@vjik)

## 1.1.0 February 09, 2024

- New #74: Add `NullTypeCaster` (@vjik)

## 1.0.0 January 29, 2024

- Initial release.
