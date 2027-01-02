<?php

function plugin_dashboard_install(){

	global $DB;

//map
   if (! $DB->tableExists("glpi_plugin_dashboard_map")) {
        $query_map = "CREATE TABLE IF NOT EXISTS `glpi_plugin_dashboard_map` (
	  `id` int(4) unsigned NOT NULL AUTO_INCREMENT,
	  `entities_id` int(4) unsigned NOT NULL,
	  `location` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
	  `lat` float NOT NULL,
	  `lng` float NOT NULL,
	  PRIMARY KEY (`id`,`entities_id`))
	  ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;";

		if (! $DB->doQuery($query_map)) {
			Toolbox::logInFile('install', 'dashboard-13: error creating table glpi_plugin_dashboard_map', true, false);
			return false;
		}

	}


	//configs

	if (! $DB->tableExists("glpi_plugin_dashboard_config")) {

        $query_conf = "CREATE TABLE IF NOT EXISTS `glpi_plugin_dashboard_config` (
	  `id` int(4) unsigned NOT NULL AUTO_INCREMENT,
	  `name` varchar(50) NOT NULL,
	  `value` varchar(125) NOT NULL,
	  `users_id` varchar(25) NOT NULL DEFAULT '',
	  PRIMARY KEY (`id`,`name`,`value`,`users_id`),
	  UNIQUE KEY `name` (`name`,`users_id`),
	  KEY `name_2` (`name`,`users_id`))
	  ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1 ; ";

		if (! $DB->doQuery($query_conf)) {
			Toolbox::logInFile('install', 'dashboard-13: error creating table glpi_plugin_dashboard_config', true, false);
			return false;
		}

	}

	dashboard_migrate_schema($DB);

	dashboard_ensure_public_links();

	return true;
}


/**
 * Compatibility entry point running the idempotent schema migrations.
 * Verified against GLPI 12.0.3: the core has no dedicated plugin update
 * hook; upgrading a plugin re-runs plugin_dashboard_install() (Setup >
 * Plugins "Upgrade" submits the install action), which already calls
 * dashboard_migrate_schema(). This function exists so any GLPI version or
 * tooling that invokes plugin_<directory>_update() still gets migrations.
 * Every migration step re-checks schema/data state, so re-runs are safe.
 */
function plugin_dashboard_update(){

	global $DB;

	dashboard_migrate_schema($DB);

	dashboard_ensure_public_links();

	return true;
}


/**
 * Ensure the public/front/* symlinks exist so GLPI 12 can serve the plugin
 * static assets.
 *
 * GLPI 12 (FrontEndAssetsListener + RequestRouterTrait::getTargetFile) maps
 * /plugins/dashboard/front/css/x.css to plugins/dashboard/public/front/css/x.css.
 * The repository ships public/front/* as git symlinks into front/*, but some
 * distribution/install paths lose them: GitHub zip downloads flatten symlinks
 * into plain files containing the link text, and manual copies may skip them
 * entirely. Without these links every CSS/JS/icon of the plugin 404s and the
 * whole UI renders unstyled (incident 2027-01-02).
 *
 * The link set is derived dynamically from the front/ directory, so new
 * subdirectories are picked up automatically on the next install/upgrade.
 * This function recreates any missing link and replaces plain-file
 * lookalikes with real symlinks. It is idempotent: correct links are left
 * untouched, and real directories (assets copied in place) are never removed.
 * Failures are logged but do not abort the install, so a broken
 * filesystem/permissions never bricks the plugin setup.
 */
function dashboard_ensure_public_links(){

	$front_dir = __DIR__ . '/front';
	$public_front = __DIR__ . '/public/front';

	if (!is_dir($front_dir)) {
		return true;
	}

	$entries = scandir($front_dir);
	if ($entries === false) {
		Toolbox::logInFile('install', 'dashboard-13: cannot scan ' . $front_dir, true, false);
		return false;
	}

	if (!is_dir($public_front) && !@mkdir($public_front, 0755, true) && !is_dir($public_front)) {
		Toolbox::logInFile('install', 'dashboard-13: cannot create ' . $public_front, true, false);
		return false;
	}

	foreach ($entries as $entry) {
		if ($entry === '.' || $entry === '..') {
			continue;
		}
		if (!is_dir($front_dir . '/' . $entry)) {
			continue;
		}

		$link = $public_front . '/' . $entry;
		$target = '../../front/' . $entry;

		// Already a correct symlink - nothing to do.
		if (is_link($link) && readlink($link) === $target) {
			continue;
		}

		// A real directory (assets copied in place) - leave it alone.
		if (is_dir($link) && !is_link($link)) {
			continue;
		}

		// Missing, a plain file (GitHub zip flattens symlinks), or a wrong link.
		if (is_link($link) || file_exists($link)) {
			@unlink($link);
		}

		if (!@symlink($target, $link)) {
			Toolbox::logInFile('install', 'dashboard-13: cannot create symlink ' . $link, true, false);
		}
	}

	return true;
}


/**
 * Idempotent schema migrations. Safe to run on fresh and existing installs,
 * and safe to re-run: every step checks the current schema/data state first.
 */
function dashboard_migrate_schema($DB){

	// config table: legacy 'entity' rows stored '-1' for "all entities"
	if ($DB->tableExists("glpi_plugin_dashboard_config")) {

		$result = $DB->doQuery("SELECT users_id FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND value = '-1' ");

		if ($result !== false) {
			while ($row = $DB->fetchAssoc($result)) {
				$users_id = $DB->escape($row['users_id']);
				$DB->doQuery("UPDATE glpi_plugin_dashboard_config SET value = '' WHERE name = 'entity' AND users_id = '".$users_id."' ");
			}
		}
	}

	// map table: unique location, but only when no duplicate locations exist
	if ($DB->tableExists("glpi_plugin_dashboard_map")) {

		$location_indexes = dashboard_location_unique_indexes($DB);

		if (count($location_indexes) == 0) {
			$duplicates = $DB->doQuery("SELECT location FROM glpi_plugin_dashboard_map WHERE location IS NOT NULL GROUP BY location HAVING COUNT(*) > 1 LIMIT 1");

			if ($duplicates === false) {
				Toolbox::logInFile('install', 'dashboard-13: cannot check duplicate locations in glpi_plugin_dashboard_map', true, false);
			}
			elseif ($DB->numrows($duplicates) > 0) {
				// Data preservation first: do not drop or merge rows automatically.
				Toolbox::logInFile('install', 'dashboard-13: duplicate locations in glpi_plugin_dashboard_map, unique index not added', true, false);
			}
			else {
				if (! $DB->doQuery("ALTER TABLE `glpi_plugin_dashboard_map` ADD UNIQUE (`location`)")) {
					Toolbox::logInFile('install', 'dashboard-13: error adding unique index on glpi_plugin_dashboard_map.location', true, false);
				}
			}
		}
	}

	// key columns: GLPI 12 requires unsigned integers for id/*_id columns;
	// legacy installs created them as signed int (GLPI 12 flags this as a
	// schema warning on the main page). Migrate signed key columns to unsigned.
	dashboard_migrate_unsigned_keys($DB);
}


/**
 * Converts signed integer key columns of the plugin tables to unsigned,
 * matching the GLPI 12 schema convention. Only id and *_id columns are
 * touched. The conversion is skipped for a column when it would be unsafe:
 * a referenced foreign key constraint or negative data values. A failing
 * column is logged and does not abort the rest of the migration.
 */
function dashboard_migrate_unsigned_keys($DB){

	$tables = [
		'glpi_plugin_dashboard_map'    => ['id', 'entities_id'],
		'glpi_plugin_dashboard_config' => ['id'],
	];

	try {
		$foreign_keys = dashboard_foreign_key_columns($DB);
	} catch (\Throwable $e) {
		// Without the foreign key map the conversion cannot be proven safe,
		// so skip it instead of risking a broken constraint.
		Toolbox::logInFile('install', 'dashboard-13: unsigned migration skipped, cannot read foreign keys: '.$e->getMessage(), true, false);
		return;
	}

	foreach ($tables as $table => $columns) {
		foreach ($columns as $column) {
			try {
				$column_type = dashboard_column_type($DB, $table, $column);

				if ($column_type === null || stripos($column_type, 'unsigned') !== false) {
					continue;
				}
				// information_schema reports types with a display width
				// (e.g. "int(4)"), so match the type name at the start.
				if (! preg_match('/^(tinyint|smallint|mediumint|int|integer|bigint)\b/i', $column_type)) {
					continue;
				}

				if (isset($foreign_keys[$table][$column])) {
					Toolbox::logInFile('install', 'dashboard-13: skipped unsigned migration for referenced column '.$table.'.'.$column, true, false);
					continue;
				}

				$negative = $DB->doQuery("SELECT COUNT(*) AS negative FROM `".$table."` WHERE `".$column."` < 0 ");

				if ($negative === false) {
					Toolbox::logInFile('install', 'dashboard-13: cannot check negative values for '.$table.'.'.$column, true, false);
					continue;
				}
				$negative_row = $DB->fetchAssoc($negative);
				if ($negative_row !== false && (int) $negative_row['negative'] > 0) {
					Toolbox::logInFile('install', 'dashboard-13: negative values in '.$table.'.'.$column.', unsigned migration skipped', true, false);
					continue;
				}

				$nullable = ' NOT NULL';
				$default = '';
				$column_info = dashboard_column_definition($DB, $table, $column);
				if ($column_info !== null) {
					$nullable = $column_info['null'] === 'YES' ? ' NULL' : ' NOT NULL';
					if ($column_info['default'] !== null) {
						$default = ' DEFAULT '.$DB->quoteValue($column_info['default']);
					}
				}

				$extra = '';
				if (dashboard_column_auto_increment($DB, $table, $column)) {
					$extra = ' AUTO_INCREMENT';
				}

				if (! $DB->doQuery("ALTER TABLE `".$table."` MODIFY `".$column."` ".$column_type." unsigned".$nullable.$default.$extra)) {
					Toolbox::logInFile('install', 'dashboard-13: error migrating '.$table.'.'.$column.' to unsigned', true, false);
				}
			} catch (\Throwable $e) {
				// GLPI 12 throws QueryException instead of returning false;
				// log and continue so one column cannot abort the migration.
				Toolbox::logInFile('install', 'dashboard-13: unsigned migration failed for '.$table.'.'.$column.': '.$e->getMessage(), true, false);
			}
		}
	}
}


/**
 * Returns the COLUMN_TYPE of a table column, or null when the column does
 * not exist.
 */
function dashboard_column_type($DB, $table, $column){

	$result = $DB->doQuery("SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '".$DB->escape($table)."' AND COLUMN_NAME = '".$DB->escape($column)."' ");

	if ($result === false) {
		return null;
	}
	$row = $DB->fetchAssoc($result);

	return $row !== false && isset($row['COLUMN_TYPE']) ? $row['COLUMN_TYPE'] : null;
}


/**
 * Returns the IS_NULLABLE and COLUMN_DEFAULT of a table column, or null
 * when the column does not exist.
 */
function dashboard_column_definition($DB, $table, $column){

	$result = $DB->doQuery("SELECT IS_NULLABLE, COLUMN_DEFAULT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '".$DB->escape($table)."' AND COLUMN_NAME = '".$DB->escape($column)."' ");

	if ($result === false) {
		return null;
	}
	$row = $DB->fetchAssoc($result);

	if ($row === false || ! isset($row['IS_NULLABLE'])) {
		return null;
	}

	return ['null' => $row['IS_NULLABLE'], 'default' => $row['COLUMN_DEFAULT']];
}


/**
 * Returns true when the table column is an AUTO_INCREMENT column.
 */
function dashboard_column_auto_increment($DB, $table, $column){

	$result = $DB->doQuery("SELECT EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '".$DB->escape($table)."' AND COLUMN_NAME = '".$DB->escape($column)."' ");

	if ($result === false) {
		return false;
	}
	$row = $DB->fetchAssoc($result);

	return $row !== false && isset($row['EXTRA']) && stripos($row['EXTRA'], 'auto_increment') !== false;
}


/**
 * Returns all foreign key constraints of the plugin tables, indexed as
 * [TABLE_NAME][COLUMN_NAME] => true.
 */
function dashboard_foreign_key_columns($DB){

	$foreign_keys = [];
	$tables = ['glpi_plugin_dashboard_map', 'glpi_plugin_dashboard_config'];

	foreach ($tables as $table) {
		$result = $DB->doQuery("SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '".$DB->escape($table)."' AND REFERENCED_TABLE_NAME IS NOT NULL ");

		if ($result === false) {
			continue;
		}
		while ($row = $DB->fetchAssoc($result)) {
			$foreign_keys[$row['TABLE_NAME']][$row['COLUMN_NAME']] = true;
		}
	}

	return $foreign_keys;
}


/**
 * Returns the names of all UNIQUE indexes that cover the map location column.
 */
function dashboard_location_unique_indexes($DB){

	$result = $DB->doQuery("SHOW INDEX FROM `glpi_plugin_dashboard_map`");

	if ($result === false) {
		return [];
	}

	$names = [];

	while ($row = $DB->fetchAssoc($result)) {
		if (isset($row['Column_name'], $row['Key_name'])
			&& $row['Column_name'] === 'location'
			&& isset($row['Non_unique']) && (int) $row['Non_unique'] === 0) {
			$names[$row['Key_name']] = true;
		}
	}

	return array_keys($names);
}


function plugin_dashboard_uninstall(){

	global $DB;

	// Legacy cleanup: glpi_plugin_dashboard_count is no longer created (the
	// table was never read or written by any front-end code), but installs
	// from older versions may still have it, so drop it here once.
	$drop_count = "DROP TABLE IF EXISTS glpi_plugin_dashboard_count";
	$DB->doQuery($drop_count);

	$drop_map = "DROP TABLE IF EXISTS glpi_plugin_dashboard_map";
	$DB->doQuery($drop_map);

	$drop_config = "DROP TABLE IF EXISTS glpi_plugin_dashboard_config";
	$DB->doQuery($drop_config);

	return true;

}
