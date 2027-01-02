<?php

// Shared query helpers for the dashboard plugin reports.
//
// These functions are deliberately kept in a separate file from inc/functions.php
// because several report pages define their own local dropdown()/conv_data()
// helpers and do not include inc/functions.php; pulling that in here would cause
// "cannot redeclare function" fatals. This file only adds new, uniquely named
// helpers so it is safe to require_once from any report.

require_once __DIR__ . '/sanitize_dates.php';

// Batch version of computeCost(): returns [tickets_id => total_cost] for many
// tickets using a single query, avoiding the per-ticket N+1 in cost reports.
function dashboard_ticket_cost_map(array $ticket_ids) {
    global $DB;

    $map = array();
    $ids = array();
    foreach ($ticket_ids as $id) {
        $id = (int) $id;
        if ($id > 0) {
            $ids[$id] = $id;
            $map[$id] = 0;
        }
    }
    if (empty($ids)) {
        return $map;
    }

    $id_list = implode(',', $ids);
    $query = "SELECT `tickets_id`, `actiontime`, `cost_time`, `cost_fixed`, `cost_material`
              FROM `glpi_ticketcosts`
              WHERE `tickets_id` IN (" . $id_list . ")
              AND (`cost_time` > 0 OR `cost_fixed` > 0 OR `cost_material` > 0)";

    $result = $DB->doQuery($query);
    if ($DB->numrows($result)) {
        while ($data = $DB->fetchAssoc($result)) {
            $tid = (int) $data["tickets_id"];
            if (!isset($map[$tid])) {
                $map[$tid] = 0;
            }
            $map[$tid] += TicketCost::computeTotalCost($data["actiontime"], $data["cost_time"],
                                                       $data["cost_fixed"], $data["cost_material"]);
        }
    }
    return $map;
}

// Build a SQL filter fragment for an integer foreign-key column from a report
// filter value. Returns '' (no filter) when the value is empty/0, otherwise an
// exact "= N" predicate. Replaces the old "LIKE '%N'" pattern which both
// matched extra ids (1, 11, 21, ...) and dropped NULL rows.
function dashboard_fk_filter($column, $value) {
    $value = (int) $value;
    if ($value <= 0) {
        return '';
    }
    return ' AND ' . $column . ' = ' . $value . ' ';
}

// Build a safe, index-friendly BETWEEN fragment for a DATETIME column covering
// a full-day range. Both endpoints come from dashboard_sanitize_date() (Y-m-d).
// Replaces "LIKE '%date%'" which forced full table scans.
function dashboard_date_between($column, $start, $end) {
    $start = dashboard_sanitize_date($start);
    $end = dashboard_sanitize_date($end);
    if ($start === null || $end === null) {
        return '';
    }
    return ' AND ' . $column . " BETWEEN '" . $start . " 00:00:00' AND '" . $end . " 23:59:59' ";
}

// Build an index-friendly BETWEEN fragment for a DATETIME column restricted to
// a contiguous list of calendar years. Replaces "DATE_FORMAT(date,'%Y') IN (...)"
// which prevented index use on glpi_tickets.date. $years is an array of ints
// (or a comma-separated string); the fragment covers min..max of the list, so a
// non-contiguous list is a superset — callers pass contiguous year lists only.
// An empty list yields "AND 1 = 0" to preserve the original "IN (0)" semantics
// (no rows), rather than dropping the filter.
function dashboard_year_between($column, $years) {
    $nums = array();
    foreach ((array) $years as $year) {
        $year = (int) $year;
        if ($year > 0) {
            $nums[] = $year;
        }
    }
    if (empty($nums)) {
        return ' AND 1 = 0 ';
    }
    $min = min($nums);
    $max = max($nums);
    return ' AND ' . $column . " BETWEEN '" . $min . "-01-01 00:00:00' AND '" . $max . "-12-31 23:59:59' ";
}

// Build an index-friendly BETWEEN fragment for a DATETIME column covering a
// full calendar month. $month is "Y-m". Replaces "date LIKE 'Y-m%'" which
// forced a full table scan.
function dashboard_month_between($column, $month) {
    if (!preg_match('/^\d{4}-\d{2}$/', (string) $month)) {
        return '';
    }
    list($year, $mon) = explode('-', $month);
    $days = (int) date('t', mktime(0, 0, 0, (int) $mon, 1, (int) $year));
    return ' AND ' . $column . " BETWEEN '" . $month . "-01 00:00:00' AND '" . $month . "-" . $days . " 23:59:59' ";
}

// Build an index-friendly BETWEEN fragment for a DATETIME column covering one
// full calendar day. $day is "Y-m-d". Replaces "date LIKE 'Y-m-d%'" which
// forced a full table scan.
function dashboard_day_between($column, $day) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $day)) {
        return '';
    }
    return ' AND ' . $column . " BETWEEN '" . $day . " 00:00:00' AND '" . $day . " 23:59:59' ";
}

// Satisfaction rating as Font Awesome stars (F1 fix). The old implementation
// referenced ../img/stars/star{N}_22.png sprites that were removed in the
// media cleanup, so the rating rendered empty. $nota is the 0-5 satisfaction
// value; out-of-range or non-numeric values are clamped to 0-5.
function dashboard_stars_html($nota) {
    $nota = (int) $nota;
    if ($nota < 0) {
        $nota = 0;
    }
    if ($nota > 5) {
        $nota = 5;
    }
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $icon = ($i <= $nota) ? 'fa-star' : 'fa-star-o';
        $color = ($i <= $nota) ? '#f0ad4e' : '#c0c0c0';
        $html .= '<i class="fa ' . $icon . '" style="color:' . $color . ';font-size:13px;" aria-hidden="true"></i> ';
    }
    return $html;
}

// Single source of truth for asset cache-busting query strings (F3 fix). The
// front pages hard-coded seven different ?v= versions across 39 asset URLs;
// every ?v= reference now calls this helper, so bumping the value here refreshes
// all asset URLs together on the next deploy.
function dashboard_asset_version() {
    return '20270102.1';
}

// JSON-encode a translated string for safe interpolation into JavaScript string
// literals (F4 fix). Raw __() output could contain quotes/backslashes that break
// the surrounding JS literal; the HEX flags keep <, >, ', ", & escaped so the
// result is safe inside <script> blocks too.
function dashboard_js_string($value) {
    return json_encode((string) $value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
}

// Read a single per-user config value from glpi_plugin_dashboard_config (Q2 fix).
// Replaces the ~90 inline "SELECT value FROM glpi_plugin_dashboard_config WHERE
// name = '<key>' AND users_id = <id>" blocks scattered across report/graph pages.
// $users_id defaults to the current session user. Return value is exactly what
// the replaced inline blocks produced: $DB->result($res, 0, 'value') — the raw
// value string, or false when no row exists. Callers' loose comparisons
// (== '' / == -1 / == 1) are unaffected by the false-vs-null distinction.
function dashboard_get_config($name, $users_id = null) {
    global $DB;
    if ($users_id === null) {
        $users_id = $_SESSION['glpiID'] ?? 0;
    }
    $users_id = (int) $users_id;
    $safe_name = $DB->escape($name);
    $sql = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = '" . $safe_name . "' AND users_id = " . $users_id;
    $res = $DB->doQuery($sql);
    return $DB->result($res, 0, 'value');
}