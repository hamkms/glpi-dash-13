<?php

function dashboard_sanitize_date($value) {
	if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
		return null;
	}
	$date = DateTime::createFromFormat('Y-m-d', $value);
	if ($date === false || $date->format('Y-m-d') !== $value) {
		return null;
	}
	return $value;
}

function dashboard_sanitize_dates($raw_start, $raw_end, $default_start, $default_end) {
	$start = dashboard_sanitize_date($raw_start);
	$end = dashboard_sanitize_date($raw_end);
	if ($start === null) {
		$start = $default_start;
	}
	if ($end === null) {
		$end = $default_end;
	}
	if ($start > $end) {
		$tmp = $start;
		$start = $end;
		$end = $tmp;
	}
	return array($start, $end);
}