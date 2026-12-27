# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.7.0] - 2026-12-27

### Added

- `NavHelper` `type` option accepts `'underline'`, which renders the Bootstrap `nav-underline` class

### Changed

- Text arguments of `DescriptionHelper::add()`, `CardHelper::render()`, `BadgeHelper` methods, `NavHelper::add()` / `addLink()`, and `CarouselHelper::add()` accept `null` and render it as an empty string. Subclasses that override these methods (or `BadgeHelper::renderColor()`) must widen the matching parameters to `?string`

## [1.6.0] - 2026-10-24

### Changed

- `TableHelper::header()`, `row()`, and `body()` return the helper for chaining (previously `void`)
- `TableHelper` render `wrapper` / `table` attributes are merged with the defaults; passing attributes without `class` keeps `table-responsive` / `table`
- `TableHelper` body cells accept `[content]` and `[content => attrs]`, matching header cells
- `NavHelper` adds `role="tablist"` only when the nav contains tab buttons; links-only navs have no role unless set in `navAttrs`
- `NavHelper` and `CarouselHelper` treat any truthy `active` (and Nav `disabled`) value as `true`
- Minimum PHP is documented as 8.2 (matching `composer.json`); CI now also runs on PHP 8.4
- Removed the `version` field from `composer.json`; versions come from git tags

### Fixed

- `CardHelper` no longer renders `headerAttrs` / `footerAttrs` as card attributes when `header` / `footer` is omitted
- `TableHelper` body options set with `body()` or the `body` render option no longer leak into the next table when the rendered table has no rows
- `TableHelper` no longer raises an undefined-key warning for a body cell given as `[content]`
- `NavHelper` appends a tab or link `class` option to the `nav-link` classes instead of dropping it
- `CarouselHelper` renders controls and indicators when `id` is `'0'`
- `docs/table.md` example used FriendsOfCake `Html->badge()` and wrong `Html->link()` / `Form->postLink()` arguments

## [1.5.0] - 2026-10-06

### Added

- `BadgeHelper` for Bootstrap 5 badges, theme color wrappers, inline button badges, and positioned notification badges
- `IconHelper` for icon-font markup with a configurable namespace and prefix (Bootstrap Icons, Font Awesome, Tabler, and other sets)

### Changed

- Split README helper documentation into per-helper files under `docs/` (`card.md`, `table.md`, `description.md`, `nav.md`, `carousel.md`, `template-customization.md`); README now covers installation, setup, and links to detailed docs
- `NavHelper` icons use `IconHelper` instead of FriendsOfCake `Html::icon()`. Array URLs use CakePHP's `Url` helper
- Removed the `friendsofcake/bootstrap-ui` dependency

## [1.4.0] - 2026-06-16

### Added

- `CarouselHelper` for Bootstrap 5 carousels with controls, indicators, crossfade transitions, autoplay, and per-slide captions
- Comprehensive `CarouselHelperTest` coverage for rendering options, accessibility attributes, active item selection, and validation rules

### Changed

- Expanded README usage/docs with full `CarouselHelper` API, options, templates, default classes, and accessibility notes

## [1.3.0] - 2026-05-23

### Added

- `TableHelper`: optional second parameter to `header()` for HTML attributes on the `<thead>` element
- GitHub Actions CI workflow (PHPUnit and code style across PHP 8.2–8.3)

### Fixed

- `NavHelper`: `active` option on tabs now activates only the chosen tab and its pane (previously the first tab could remain active as well)
- `NavHelper`: tab buttons now include `id="{tab-id}-tab"` for correct `aria-labelledby` linkage with tab panels

### Changed

- Raised minimum requirements to PHP 8.2+, CakePHP 5.3+, and FriendsOfCake/bootstrap-ui 5.1+
- Expanded README with helper API details, attribute-merging behavior, and `NavHelper` accessibility notes

## [1.2.0] - 2026-01-26

### Changed

- Renamed `Plugin` class to `BootstrapUIPlugin` to fix CakePHP 5.3.0 deprecation warning

## [1.1.0] - 2025-12-01

### Added

- `TableHelper`: Added `body()` method to set HTML attributes on `<tbody>` element
- `TableHelper`: Added `body` option to `render()` method for tbody attributes
- `TableHelper`: Added optional second parameter to `row()` method for row attributes

## [1.0.0] - 2025-11-30

### Added

- Initial release
- `CardHelper` for Bootstrap card components
- `TableHelper` for responsive HTML tables
- `DescriptionHelper` for description lists
- `NavHelper` for Bootstrap 5 nav tabs and pills
