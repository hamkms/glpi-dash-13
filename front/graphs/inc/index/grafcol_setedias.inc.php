<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';

$data_inis = date("Y-m-d");  //hoje
$data_fins = date('Y-m-d', strtotime('-6 days'));

$sql_tecd = "
SELECT DATE_FORMAT(date, '%Y-%m-%d') as data, COUNT(id) as conta 
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.date BETWEEN '" . $data_fins ." 00:00:00' AND '".$data_inis." 23:59:59'
". $entidade ."
GROUP BY data
ORDER BY data ASC ";

$query_tecd = $DB->doQuery($sql_tecd);

$arr_grfa = array();

while ($row = $DB->fetchAssoc($query_tecd)) { 
	$arr_grfa[$row['data']] = (int) $row['conta'];
}

$week_labels = array();
$total_data = array();

$cursor = strtotime($data_fins);
$last = strtotime($data_inis);

while ($cursor <= $last) {
	$day = date('Y-m-d', $cursor);
	$week_labels[] = date('d M', $cursor);
	$total_data[] = isset($arr_grfa[$day]) ? $arr_grfa[$day] : 0;
	$cursor = strtotime('+1 day', $cursor);
}

$labelsJson = json_encode($week_labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$totalJson = json_encode($total_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var dayLabels = __DAY_LABELS__;
	var totalData = __TOTAL_DATA__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf7', {
		tooltip: {
			trigger: 'axis'
		},
		xAxis: {
			type: 'category',
			data: dayLabels,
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
		grid: {
			left: 16,
			right: 24,
			top: 24,
			bottom: 12,
			containLabel: true
		},
		series: [
			{
				type: 'bar',
				barMaxWidth: 56,
				data: totalData
			}
		]
	});
});

</script>
HTML;

$script = str_replace('__DAY_LABELS__', $labelsJson, $script);
$script = str_replace('__TOTAL_DATA__', $totalJson, $script);

echo $script;

?>