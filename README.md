# dashboard-13

[![Download release](https://img.shields.io/github/v/release/hamkms/glpi-dash-13?display_name=tag&label=Download%20plugin&logo=github)](https://github.com/hamkms/glpi-dash-13/releases/latest)
[![Official GLPI Docker image](https://img.shields.io/badge/Official%20Docker%20image-glpi%2Fglpi-2496ED?logo=docker&logoColor=white)](https://hub.docker.com/r/glpi/glpi)

**Plugin version:** 1.1.7<br>
**GLPI plugin directory/key:** `dashboard` (retained for upgrade compatibility)<br>
**GLPI target:** 12.0.x (tested on 12.0.3)<br>
**License:** GPLv2+ (`GPL-2.0-or-later`)<br>
**Maintainer:** Ham.Hameleon · [ham.kms@gmail.com](mailto:ham.kms@gmail.com)<br>
**Project:** <https://github.com/hamkms/glpi-dash-13>

Download the ready-to-install `dashboard` plugin ZIP from [GitHub Releases](https://github.com/hamkms/glpi-dash-13/releases/latest). The official GLPI container image is maintained separately by the GLPI project at [glpi/glpi on Docker Hub](https://hub.docker.com/r/glpi/glpi).

## Screenshots

![Dashboard overview](docs/screenshots/Screenshot-001.png)

![Asset inventory](docs/screenshots/Screenshot-002.png)

## Project history

dashboard-13 is the logical community-maintained continuation of the original GLPI Dashboard plugin created by Stevenes Donato. The original author and contributors retain credit for their work. This is an independent community project, not an official release by the original author or the GLPI project.

The technical plugin directory and callback key remain `dashboard` to preserve existing plugin tables, settings, and GLPI callbacks. GLPI displays the plugin as **dashboard-13**.

## Compatibility

- Target GLPI 12.0.x; tested on GLPI 12.0.3 and PHP 8.4.
- Plugin metadata targets the GLPI 12.0.x series.
- Other GLPI/PHP versions and all legacy features have not been fully tested. Back up the database and plugin directory, then test in staging before production use.

## Installation

1. Extract the `dashboard` directory into GLPI's `plugins` directory. Keep the technical directory named `dashboard`.
2. Ensure the GLPI web server can read the plugin files.
3. In GLPI, open **Setup > Plugins**, install the plugin displayed as dashboard-13, then activate it.
4. The existing plugin navigation entry keeps its translated Dashboard label for compatibility.

When GLPI is served from its `public/` document root, expose plugin assets using the method supported by that GLPI deployment. Do not copy environment-specific symlinks from another server.

## Development in Visual Studio Code

Open this repository folder in VS Code. Recommended PHP extensions and consistent editor settings are listed in `.vscode/extensions.json` and `.editorconfig`. The repository has an `origin` remote configured for the project. No credentials are stored in the workspace; authenticate through VS Code/Git when publishing.

## Continuous integration

GitHub Actions runs PHP syntax checks on every push to `main`, pull request, or manual workflow dispatch. The lint job uses PHP 8.4, the project's tested PHP version.

## Publication status

The repository is maintained at <https://github.com/hamkms/glpi-dash-13>. CI checks syntax but does not replace testing against a GLPI installation. Review the complete diff and scan for private data before each publication.

## Maintenance features

- GLPI 12 compatibility fixes for dashboard setup, asset reports, global reports, and the location map.
- On-demand loading for asset sections and inventory tables for additional equipment types.
- GLPI assets picker uses the native GLPI SVG illustration sprite for its ten asset types.
- All ten asset icon/count columns stay in one table row, with transparent tile surfaces and readable dark count labels.
- Asset-type SVGs render at one quarter of their previous width with proportional height; hit targets stay large.
- The SVG asset icons were subsequently doubled to 1.75rem after the initial reduction proved too small.
- The SVG size override loads after each selected legacy theme and uses a scoped high-priority selector.
- SVG icon dimensions use a compact viewport and the GLPI 12 theme override loads after the legacy theme so its size is not overwritten.
- Removed the text shadow from the Assets page heading.
- Server information is displayed in a standalone widget that can be independently hidden or restored from the Widgets controls.
- Server information is an independent widget that can be shown or hidden with the Widgets controls.
- The Server Info widget preserves the existing per-user Info setting; deployments without server shell utilities simply omit the widget content.
- The Server Info close icon is borderless like the close controls on other widgets.
- Dark navy default theme, matching Highcharts palette, and consistent heights for the six summary tiles.
- Home dashboard grid aligned symmetrically within the viewport; removed conflicting Bootstrap row/column offsets.
- The iframe's sidebar-offset `.content` wrapper is replaced by a full-width dashboard wrapper; Bootstrap offsets on the summary row are reset.
- Widget menu actions use sentence-case labels, and the action buttons reserve space for the close control.
- Top-level navigation labels, icons, and arrows stay white over the blue hover background for readable contrast.
- Fixed dashboard content disappearing after first paint: restored widget order is now limited to real widgets inside `#widgets`, and stale localStorage widget IDs are discarded.
- Reduced repeated per-row SQL queries; the embedded software list is limited to 1,000 rows.

## Acknowledgements

Thanks to the Russian-speaking GLPI community for active collaboration, testing, and support: <https://t.me/glpi_ru>.

## License and third-party notices

The project is licensed under GPLv2 or, at your option, any later version; see `COPYING.txt`. Third-party components retain their own licenses and attribution notices. Original Dashboard code remains credited to its respective authors.
