<?php
/**
 * Thin wrapper: "Tickets by Group - Assigned" report (assigned groups).
 * Shared implementation: inc/rel_grupo_report.inc.php
 */
$rg_self = 'rel_grupo_tec.php';
$rg_title_suffix = ' - ' . __('Assigned');
$rg_group_type = 2;

require __DIR__ . '/inc/rel_grupo_report.inc.php';