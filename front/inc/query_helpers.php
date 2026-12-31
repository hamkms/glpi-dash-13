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