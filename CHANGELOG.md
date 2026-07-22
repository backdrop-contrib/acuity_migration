# Changelog — acuity_migration

Dev convention: the `.info` carries no `version` (the release packager adds it);
this changelog is the running version tally. On release, the top heading's
`(unreleased)` becomes the release date.

## 1.x-1.0.0-beta1 (2026-07-22)

First release: the framework hub for the Acuity migration tools, split out of
acuity_wpmc so the dashboard is platform-agnostic and shared by every importer.
Git tag: `1.x-1.0.0-beta1`.

- **Dashboard** at `admin/config/acuity-migration`, grouping migration utilities
  by platform category. Categories are declared by the installed modules
  (`hook_acuity_migration_category_info()`), not hardcoded here, so the dashboard
  shows exactly the platforms the site has migration modules for.
- **Registration contract** `hook_acuity_migration_group_info()` — a utility
  registers as a card (title, description, url, category, optional weight and
  `export_tables`). Documented in `acuity_migration.api.php`.
- **Path-segment categories:** each platform is a real path
  (`admin/config/acuity-migration/<category>`), so a platform has a natural home
  for its own setup step (e.g. the WordPress DB connection).
- **Shared Overview checklist** (`acuity_migration_checklist()`): a light widget
  utilities drop onto their Overview tab to show prerequisites consistently;
  optional steps render muted, never as a red incomplete.
- **Clean admin bar:** `hook_admin_bar_output_alter()` strips the hub's
  descendants from the admin menu so only the hub shows and utilities are reached
  via dashboard cards (their tabs still render on the pages). Works around
  Backdrop's admin bar rendering local tasks as menu children.
- No schema, no config, no source-database access — pure framework.
