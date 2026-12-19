# Deferred Tasks

## Review jquery.address dependency

**Status:** Deferred; do not remove the library without completing the checks below.

`front/js/jquery.address-1.6.min.js` is included by `front/index2.php`, `front/main.php`, `front/main2.php`, `front/sh/main.php`, and `front/sh/template.php`. No direct application calls to `$.address` or links using `rel="address:"` were found. However, the library installs global `hashchange`/`popstate` handlers and can automatically intercept matching links and form submissions. `front/js/core.js` also manages hash-based AJAX navigation, so static search alone cannot establish whether Address is redundant.

### Safe validation plan

1. Use a staging copy and back up the plugin and database. Do not test removal on production.
2. Disable only the `jquery.address` include in one template, beginning with `front/main2.php`; leave the file and all other includes intact.
3. With an authenticated GLPI session, compare the baseline and test build for normal dashboard tab navigation, direct URLs containing a hash, page refresh on a selected tab, browser Back/Forward, and filter/form submission.
4. Record URL/hash, selected tab, returned content, Network requests, and Console errors for each scenario.
5. If behavior is unchanged, repeat separately for `front/main.php`, `front/index2.php`, `front/sh/main.php`, and `front/sh/template.php`, including their own navigation and forms.
6. Remove the include and library only after all five templates pass, then repeat the full regression checklist and PHP/CI checks.

**Owner validation required:** a maintainer with an authenticated GLPI staging session must perform the interactive checks before removal.

## Complete multimedia audit follow-up

**Status:** Deferred; candidate assets are intentionally retained pending confirmation.

The first multimedia audit was based mainly on exact filename searches and misclassified several resources used through CSS, theme selectors, dynamic paths, or third-party map code. Before removing any further media, verify the following on staging and update the audit inventory:

- `front/img/blank1.gif`, `close.png`, `down1.png`, `down2.png`, `downa.png`, `reset.png`, `up1.png`, `user.png`, `user1.png`, `s.png`, `s0.png` through `s5.png`, `star.png`, `star-d.png`, and `table-img.png`: search all PHP/JS/CSS/HTML plus runtime-generated markup and check their historical/theme-specific role. These were retained during the first safe cleanup.
- `front/map/images/0.png`, `1.png`, `2.png`, `3.png`, `green1.png`, `green-marker.png`, `red1.png`, `red-marker.png`, and `front/map/css/images/green1.png`/`red1.png`: inspect both map pages, Leaflet plugins, marker-cluster CSS, and browser Network requests with normal and clustered maps.
- `front/fonts/fontawesome-webfont.svg`, `glyphicons-halflings-regular.svg`, `FontAwesome.otf`, and `front/fonts/josefinsans-regular.eot`: these are font fallbacks; compare supported browser/font formats and inspect failed font requests before removal.
- `front/img/lens.png`, `skin-nav-bullets.png`, `ico-gallery-trash.png`, `select-bg.png`, and `front/img/jquery-ui/slider-handler.png`/`slider-handler2.png`: CSS references exist but the files are missing. Decide whether to restore the assets or intentionally remove/replace the CSS rules, then verify the affected search, theme navigation, gallery, and slider controls.
- `front/img/logo_big.png` in PDF reports resolves to the GLPI installation's `pics/` directory, not this plugin's `front/img`; verify on GLPI before changing the fallback.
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

**Status:** Deferred; redundant but harmless (owner decision 2026-12-19, cleanup postponed).

The staging `glpi_plugin_dashboard_map` table carries the intended `UNIQUE` index on `location` plus twelve redundant duplicates (`location`, `location_2` … `location_12`), an artifact of older code that added the index without checking existing ones. Current migration code (`dashboard_location_unique_indexes()` in `hook.php`) detects any existing unique index on the column and never adds more, so the count cannot grow further. The duplicates are semantically redundant and do not affect data or query behavior; they only add schema noise and marginal write overhead.

If cleanup is ever desired: create a full database backup first, drop the duplicates keeping a single `UNIQUE KEY` on `location` (e.g. `ALTER TABLE glpi_plugin_dashboard_map DROP INDEX location_2, DROP INDEX location_3, ...`), then verify with `SHOW INDEX` that exactly one unique index on `location` remains and that map pages still load. Do not run this without an explicit owner decision and a verified database backup.

## Map coordinates form on single-root-entity installs

**Status:** Deferred; environment limitation, not a code defect (owner decision 2026-12-19).

`front/map/insert_coord.php` rejects `id <= 0` (`Invalid entity ID`, HTTP 400) as an input guard. The root entity in GLPI always has `id = 0`, and the staging database currently contains only the root entity, so the entity coordinates form (`inc/config.class.php`) cannot save anything there. On installations with child entities (non-zero IDs) the form works as designed; the guard is intentional and must not be relaxed. If verification is ever desired, create a temporary child entity on a copy/staging, confirm save/redirect, then remove it.

## SLA/OLA graph and report pages (legacy schema columns)

**Status:** Deferred; owner decision 2026-12-19 — SLA/OLA rules are not configured on the server yet, so this family is not in use.

`front/graphs/oltsa.php`, `oltsr.php`, `slas.php`, `sltsa.php`, and `sltsr.php` query legacy columns (`glpi_tickets.olas_id_tto`, `glpi_tickets.olas_id_ttr`, `glpi_tickets.slas_id`, `glpi_olas.type`) that do not exist in the GLPI 12 schema, so these pages fail with a server error. The same family includes the related report pages `front/reports/rel_slas.php`, `rel_sltsa.php`, `rel_sltsas.php`, `rel_oltsa.php`, `rel_oltsas.php`, `rel_oltsr.php`, `rel_oltsrs.php` and a "por SLA" link in `front/sh/template.php`. Do not fix or remove this family without an explicit owner decision; if SLA/OLA analytics are ever needed, the queries must be rewritten against the GLPI 12 SLA/OLA schema (or the feature removed like the previously retired upload/notify functions).

## Setup > Plugins row layout for this plugin

**Status:** Deferred; owner decision 2026-12-19 — cosmetic question, not a defect, no action required.

In GLPI **Setup > Plugins**, other plugins display License/Author/Version on three lines while this plugin appears on one. Investigation so far (read-only) found the `glpi_plugins` rows clean and structurally identical to other plugins, and the GLPI core rendering path (`Plugin::getSpecificValueToDisplay()` + search output with `Search::LBBR`/`LBHR` markers) is shared by all plugins, so no plugin-side lever affects the wrapping; the difference is likely visual/viewport-dependent. No code change is needed; if it is ever revisited, compare the rendered `<td>` markup of this plugin's row with another plugin's row in the same browser, or capture a screenshot. Do not reinstall the plugin as a remedy.
