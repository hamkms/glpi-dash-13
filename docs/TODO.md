# Deferred Tasks

## Review jquery.address dependency

**Status:** Resolved (2026-12-20). The library was removed after the safe validation plan below was completed on staging.

Static analysis found no usage anywhere in the plugin: no `$.address` API calls, no links using `rel="address:"`, no `$.fn.address()` interception bindings, and no subscribers to the library's `init`/`change` events. The concern about `front/js/core.js` hash-based AJAX navigation turned out to be moot: its `loadPage()` body is fully commented out, so hash navigation there is dead code (it only writes the hash to `localStorage`). With no subscribers and default options (`crawlable`/`wrap` off), the library's load-time side effects are inert: it binds `hashchange`/`popstate`/`unload`/`ajaxComplete` handlers whose callbacks do nothing, never rewrites URLs, and never wraps the DOM.

The staging A/B followed the validation plan: plugin and database backups first, then the include was disabled one template at a time (starting with `front/main2.php`), each page compared against its baseline with an authenticated session (HTTP diff plus headless-browser checks of page rendering, direct hash URLs, hash changes, and Back/Forward). All five templates (`front/main2.php`, `front/main.php`, `front/index2.php`, `front/sh/main.php`, `front/sh/template.php`) returned 200 with HTML identical except the removed script line and showed no behavior or console differences. On the two orphan `sh/` pages the include was already a dead 404 reference (those pages have no `js/` asset directory), so removal was behavior-neutral there as well. Only after all five passed were the include lines and `front/js/jquery.address-1.6.min.js` itself removed; PHP lint and CI checks passed.

## Complete multimedia audit follow-up

**Status:** Deferred; candidate assets are intentionally retained pending confirmation.

The first multimedia audit was based mainly on exact filename searches and misclassified several resources used through CSS, theme selectors, dynamic paths, or third-party map code. Before removing any further media, verify the following on staging and update the audit inventory:

- `front/img/blank1.gif`, `close.png`, `down1.png`, `down2.png`, `downa.png`, `reset.png`, `up1.png`, `user.png`, `user1.png`, `s.png`, `s0.png` through `s5.png`, `star.png`, `star-d.png`, and `table-img.png`: search all PHP/JS/CSS/HTML plus runtime-generated markup and check their historical/theme-specific role. These were retained during the first safe cleanup.
- `front/map/images/0.png`, `1.png`, `2.png`, `3.png`, `green1.png`, `green-marker.png`, `red1.png`, `red-marker.png`, and `front/map/css/images/green1.png`/`red1.png`: inspect both map pages, Leaflet plugins, marker-cluster CSS, and browser Network requests with normal and clustered maps.
- `front/fonts/fontawesome-webfont.svg`, `glyphicons-halflings-regular.svg`, `FontAwesome.otf`, and `front/fonts/josefinsans-regular.eot`: these are font fallbacks; compare supported browser/font formats and inspect failed font requests before removal.
- `front/img/lens.png`, `skin-nav-bullets.png`, `ico-gallery-trash.png`, `select-bg.png`, and `front/img/jquery-ui/slider-handler.png`/`slider-handler2.png`: CSS references exist but the files are missing. Decide whether to restore the assets or intentionally remove/replace the CSS rules, then verify the affected search, theme navigation, gallery, and slider controls.
- ~~`front/img/logo_big.png` in PDF reports resolves to the GLPI installation's `pics/` directory, not this plugin's `front/img`; verify on GLPI before changing the fallback.~~ **Resolved (2026-12-21):** Both server-side and client-side report export have been removed. DataTables Export menus (CSV, Excel, and PDF) have also been removed; the dashboard is a visual status panel, and report export is handled elsewhere. The `logo_big.png` reference no longer exists in the plugin. Copy and Print buttons on report tables were intentionally kept; the last leftover Export buttons (`csvHtml5`/`excelHtml5` in `front/assets/inventory_report.php`) were removed on 2027-01-01 to complete this decision.
- `front/img/green1.png` and `red1.png` plus `front/map/css/images/green1.png` and `red1.png`: inspect the custom Leaflet beautify-marker plugin/default icon lookup and check for 404s in authenticated map pages before removal.
- `front/img/s.png` and `s0.png` through `s5.png`: filenames may be generated dynamically by legacy status/score code; confirm every historical report and notification path before removal.

Do not delete this list mechanically. The audit must account for exact relative paths, CSS URLs, runtime-generated filenames, library defaults, and GLPI-provided files.

## Broken legacy image references

**Status:** Deferred; references are present but target assets are missing.

- `front/css/elements.css` references `front/img/select-bg.png`, `front/img/jquery-ui/slider-handler.png`, and `front/img/jquery-ui/slider-handler2.png`.
- `front/css/layout.css` references `front/img/lens.png` and `front/img/skin-nav-bullets.png`.
- `front/css/icons.css` references `front/img/ico-gallery-trash.png`.

Decide whether to restore compatible assets or remove/replace the obsolete CSS rules. Verify selects, sliders, search input, theme navigation, and gallery delete controls in the affected legacy skins before closing this task.

## Duplicate unique indexes on map location column

**Status:** Resolved (2026-12-19). The staging `glpi_plugin_dashboard_map` table previously carried the intended `UNIQUE` index on `location` plus twelve redundant duplicates (`location`, `location_2` … `location_12`), an artifact of older code that added the index without checking existing ones. The duplicates were removed by a clean plugin reinstall on staging (owner-authorized, after a verified full database backup): uninstall dropped the table, and reinstall recreated it from `hook.php` (no `UNIQUE` in the `CREATE TABLE`) followed by `dashboard_migrate_schema()`, which added exactly one `UNIQUE` index on `location`. `SHOW INDEX` now confirms a single unique index on the column, and the map page loads. No manual `DROP INDEX` was needed. Current migration code (`dashboard_location_unique_indexes()` in `hook.php`) still detects any existing unique index and never adds more, so the count cannot grow again.

## Map coordinates form on single-root-entity installs

**Status:** Resolved (2027-01-01). The root entity is now supported.

Previously `front/map/insert_coord.php` rejected `id <= 0` (`Invalid entity ID`, HTTP 400), so on installations whose only entity is the root (GLPI always gives it `id = 0`) the entity coordinates form (`inc/config.class.php`) could not save anything, and the tickets map kept showing the "Enter the latitude and longitude" alert. The guard was replaced with a strict non-negative-integer validation (`/^\d+$/`), keeping the real checks (`Entity::getFromDB` → 404, `Entity` UPDATE right → 403). The entity coordinates are now also loaded for the root entity, and the "any coordinates configured" counter on the map page counts rows correctly (`SELECT COUNT(*)` instead of counting the columns of a single fetched row). Verified on staging with the single-root-entity database.

## SLA/OLA graph and report pages (legacy schema columns)

**Status:** Deferred; owner decision 2026-12-19 — SLA/OLA rules are not configured on the server yet, so this family is not in use. Updated 2027-01-01 to reflect the current file state.

Remaining files: graph pages `front/graphs/oltsa.php`, `oltsr.php`, `sltsa.php`, `sltsr.php` and report pages `front/reports/rel_sla.php`, `rel_slas.php`, `rel_sltsa.php`, `rel_sltsas.php`, `rel_sltsr.php`, `rel_sltsrs.php`, `rel_oltsa.php`, `rel_oltsas.php`, `rel_oltsr.php`, `rel_oltsrs.php`. `front/graphs/slas.php` was removed in wave 28 (Highcharts cleanup); the "por SLA" link lived in the removed `front/sh/template.php`.

The four OLA reports (`rel_oltsa/oltsas/oltsr/oltsrs`) were migrated to the GLPI 12 schema (`glpi_items_olas`) on 2026-12-31 and no longer query removed legacy columns. The remaining `slas_id_tto`/`slas_id_ttr` references (`rel_sltsa.php`, `rel_sltsr.php`, `rel_sltsas.php`, `rel_sltsrs.php`, `grafbar_sltsa_mes.inc.php`, `grafbar_sltsr_mes.inc.php`) use columns that exist in the GLPI 12 schema; `$id_sla` is `(int)`-cast in those reports, so there is no injection there.

Do not fix or remove this family without an explicit owner decision; if SLA/OLA analytics are ever needed, verify each page against the GLPI 12 SLA/OLA schema first (or remove the feature like the previously retired upload/notify functions).

## Signed integer keys in plugin tables (GLPI 12 schema warning)

**Status:** Resolved (2026-12-21). Fixed in `hook.php` and verified end-to-end on staging.

GLPI 12 flags signed integer primary/foreign key columns on the main page ("В 3 столбцы первичных или внешних ключей имеют тип целых чисел со знаком…", core check `DBmysql::checkForDeprecatedTableOptions()` / `migration:unsigned_keys`). The three flagged columns all belong to this plugin's tables: `glpi_plugin_dashboard_config.id`, `glpi_plugin_dashboard_map.id`, and `glpi_plugin_dashboard_map.entities_id` — they were created as signed `int(4)` by the original plugin schema. (`glpi_plugin_dashboard_count.id` was already unsigned.)

Fix in `hook.php`:

1. `CREATE TABLE` statements now define `id` / `entities_id` as `int(4) unsigned`, so fresh installs never trigger the warning.
2. New idempotent migration `dashboard_migrate_unsigned_keys()` (called from `dashboard_migrate_schema()`) converts signed key columns to unsigned on existing installs. It preserves NULLABLE/DEFAULT/AUTO_INCREMENT, skips columns that are referenced by foreign keys, and skips a column when it contains negative values (data preservation first, logged to `install.log`).
3. Bug found during staging verification: `information_schema.COLUMN_TYPE` reports types with a display width (`int(4)`), so the original exact-match type check silently skipped every column and the migration was a no-op (this is why `config.id` was never converted and had to be altered manually on staging). Replaced with a prefix regex match; the per-column work is also wrapped in `try/catch (\Throwable)` because GLPI 12 `doQuery()` throws `QueryException` instead of returning `false`, so a failing column can no longer abort the migration silently.

Staging verification (2026-12-21): the three columns were reverted to signed `int(4)`, `plugin:install dashboard --force` re-ran the migration, and all three came back as `int(4) unsigned` with no errors logged; GLPI emitted the signed-key warnings only while the columns were signed and none afterwards. The plugin was re-activated after the forced reinstall (`state = ACTIVATED`).

## Setup > Plugins row layout for this plugin

**Status:** Deferred; owner decision 2026-12-19 — cosmetic question, not a defect, no action required.

In GLPI **Setup > Plugins**, other plugins display License/Author/Version on three lines while this plugin appears on one. Investigation so far (read-only) found the `glpi_plugins` rows clean and structurally identical to other plugins, and the GLPI core rendering path (`Plugin::getSpecificValueToDisplay()` + search output with `Search::LBBR`/`LBHR` markers) is shared by all plugins, so no plugin-side lever affects the wrapping; the difference is likely visual/viewport-dependent. No code change is needed; if it is ever revisited, compare the rendered `<td>` markup of this plugin's row with another plugin's row in the same browser, or capture a screenshot. Do not reinstall the plugin as a remedy.
