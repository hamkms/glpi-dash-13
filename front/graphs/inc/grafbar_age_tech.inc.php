<?php
global $DB;

$datai_s = date("Y-m-d");  //hoje
$dataf_s = date('Y-m-d', strtotime('-6 days'));

$datai_q = date('Y-m-d', strtotime('-6 days'));
$dataf_q = date('Y-m-d', strtotime('-14 days'));

$datai_m = date('Y-m-d', strtotime('-15 days'));
$dataf_m = date('Y-m-d', strtotime('-29 days'));

$datai_m1 = date('Y-m-d', strtotime('-30 days'));
$dataf_m1 = date('Y-m-d', strtotime('-59 days'));

$datai_m2 = date('Y-m-d', strtotime('-60 days'));
$dataf_m2 = date('Y-m-d', strtotime('-365 days'));

$buckets = array(
	'1-7',
	'7-15',
	'15-30',
	'> 30',
	'> 60'
);

$ranges = array(
	array($dataf_s, $datai_s),
	array($dataf_q, $datai_q),
	array($dataf_m, $datai_m),
	array($dataf_m1, $datai_m1),
	array($dataf_m2, $datai_m2)
);

$counts = array();

foreach ($ranges as $range) {
	list($data_from, $data_to) = $range;

	$sql = "
SELECT COUNT(glpi_tickets.id) as conta
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
AND glpi_tickets_users.users_id = " . $_SESSION['glpiID'] . "
AND glpi_tickets.date BETWEEN '" . $data_from . " 00:00:00' AND '" . $data_to . " 23:59:59'
" . $entidade_age . "
AND status NOT IN ('5','6') ";

	$query = $DB->doQuery($sql);
	$counts[] = (int) $DB->result($query, 0, 'conta');
}

$seriesJson = array(
	array(
		'name' => __('Tickets','dashboard'),
		'counts' => $counts
	)
);

$seriesDataJson = json_encode($seriesJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$bucketsJson = json_encode($buckets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$daysNameJson = json_encode(__('days','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('Open Tickets Age','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var seriesData = __SERIES_DATA__;
	var chartTitle = __TITLE__;
	var buckets = __BUCKETS__;
	var daysName = __DAYS_NAME__;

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

	window.dashboardChart('graf_time', {
		title: {
			text: chartTitle
		},
		tooltip: {
			confine: true,
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		legend: {
			top: 30,
			left: 'center',
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		grid: {
			left: 16,
			right: 16,
			top: 64,
			bottom: 30,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: buckets,
			name: daysName,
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

$script = str_replace('__SERIES_DATA__', $seriesDataJson, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__BUCKETS__', $bucketsJson, $script);
$script = str_replace('__DAYS_NAME__', $daysNameJson, $script);

echo $script;