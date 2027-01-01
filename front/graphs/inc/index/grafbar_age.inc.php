<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';


$today = date("Y-m-d");

$buckets = array(
	'< 1',
	'1-7',
	'7-15',
	'15-30',
	'> 30',
	'> 60'
);

$bucketsSql = array(
	'(DATEDIFF(solvedate, date) < 1)',
	'(DATEDIFF(solvedate, date) >= 1 AND DATEDIFF(solvedate, date) < 7)',
	'(DATEDIFF(solvedate, date) >= 7 AND DATEDIFF(solvedate, date) < 15)',
	'(DATEDIFF(solvedate, date) >= 15 AND DATEDIFF(solvedate, date) < 30)',
	'(DATEDIFF(solvedate, date) >= 30 AND DATEDIFF(solvedate, date) < 60)',
	'(DATEDIFF(solvedate, date) >= 60)'
);

$typeNames = array(
	2 => __('Request'),
	1 => __('Incident')
);

$seriesJson = array();

foreach ($typeNames as $type => $typeName) {
	$counts = array();
	foreach ($bucketsSql as $condition) {
		$sql = "
SELECT COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = " . (int) $type . "
AND glpi_tickets.solvedate IS NOT NULL
AND " . $condition . "
" . dashboard_year_between("date", $arr_years) . "
" . $entidade . "
AND DATE( solvedate ) <= '" . $today . "'";
		$query = $DB->doQuery($sql);
		$counts[] = (int) $DB->result($query, 0, 'conta');
	}
	$seriesJson[] = array(
		'name' => $typeName,
		'counts' => $counts
	);
}

$seriesDataJson = json_encode($seriesJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$daysNameJson = json_encode(__('days','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var seriesData = __SERIES_DATA__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var series = [];

	$.each(seriesData, function (index, def) {
		series.push({
			name: def.name,
			type: 'bar',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: def.counts
		});
	});

	window.dashboardChart('graf8', {
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		legend: {
			top: '4%',
			left: 'center',
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		grid: {
			left: 16,
			right: 16,
			top: 44,
			bottom: 30,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: __BUCKETS__,
			name: __DAYS_NAME__,
			nameLocation: 'middle',
			nameGap: 26,
			nameTextStyle: {
				color: themeColor('--dashboard-muted', '#687385')
			},
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		yAxis: {
			type: 'value',
			min: 0,
			minInterval: 1,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: series
	});
});

</script>
HTML;

$bucketsJson = json_encode($buckets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$script = str_replace('__SERIES_DATA__', $seriesDataJson, $script);
$script = str_replace('__BUCKETS__', $bucketsJson, $script);
$script = str_replace('__DAYS_NAME__', $daysNameJson, $script);

echo $script;