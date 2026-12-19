<?php

function dashboard_allowed_theme($value, $default = 'material.css') {
    $allowed = array('default.css', 'material.css', 'glpi.css', 'graphite.css', 'nature.css', 'dark.css', 'trans.css');
    if (!is_string($value) || !in_array($value, $allowed, true)) {
        return $default;
    }
    return $value;
}

function dashboard_allowed_chart_theme($value, $default = 'default.js') {
    $allowed = array('default.js', 'dark-unica.js', 'grid-light.js', 'grid-night.js', 'sand-signika.js', 'gray.js');
    if (!is_string($value) || !in_array($value, $allowed, true)) {
        return $default;
    }
    return $value;
}

function dashboard_allowed_background($value, $default = 'bg1.jpg') {
    $allowed = array('back.jpg', 'bg1.jpg', 'bg2.jpg', 'bg3.jpg', 'bg4.jpg', 'bg5.jpg', 'bg6.jpg', 'bg7.jpg', 'bg8.jpg', 'bg9.jpg', 'bg10.jpg', 'bg11.jpg');
    if (!is_string($value) || !in_array($value, $allowed, true)) {
        return $default;
    }
    return $value;
}