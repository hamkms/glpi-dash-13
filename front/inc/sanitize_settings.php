<?php

function dashboard_allowed_theme($value, $default = 'material.css') {
    $allowed = array('default.css', 'material.css', 'glpi.css', 'graphite.css', 'nature.css', 'dark.css', 'trans.css');
    if (!is_string($value) || !in_array($value, $allowed, true)) {
        return $default;
    }
    return $value;
}