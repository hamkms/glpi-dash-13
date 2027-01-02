<?php
/**
 * Thin wrapper: "Tickets by Group - Requester" report (requester groups).
 * Shared implementation: inc/rel_grupo_report.inc.php
 */
$rg_self = 'rel_grupo_req.php';
$rg_title_suffix = ' - ' . __('Requester', 'dashboard');
$rg_group_type = 1;

require __DIR__ . '/inc/rel_grupo_report.inc.php';