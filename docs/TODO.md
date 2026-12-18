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
