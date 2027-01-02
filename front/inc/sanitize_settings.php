<?php

function dashboard_allowed_theme($value, $default = 'material.css') {
    $allowed = array('default.css', 'material.css', 'glpi.css', 'graphite.css', 'nature.css', 'dark.css', 'trans.css');
    if (!is_string($value) || !in_array($value, $allowed, true)) {
        return $default;
    }
    return $value;
}

// Session keys used by the plugin to carry the active colour theme between pages
// (Q5 fix). They used to be the bare, unprefixed 'theme' / 'style' keys, which
// live in the shared GLPI session namespace alongside every other plugin's keys
// and could be overwritten by an unrelated plugin or by GLPI itself. Both keys
// are now namespaced; the reader still falls back to the legacy keys so a theme
// chosen before the upgrade keeps working for the remainder of that session.
const DASHBOARD_SESSION_THEME = 'plugin_dashboard_theme';

function dashboard_theme_store($theme) {
    $_SESSION[DASHBOARD_SESSION_THEME] = dashboard_allowed_theme($theme);
    // Drop the unprefixed keys so a stale value cannot shadow the namespaced one.
    unset($_SESSION['theme'], $_SESSION['style']);
}

function dashboard_theme_current() {
    $stored = $_SESSION[DASHBOARD_SESSION_THEME] ?? ($_SESSION['style'] ?? $_SESSION['theme'] ?? '');
    return dashboard_allowed_theme($stored);
}