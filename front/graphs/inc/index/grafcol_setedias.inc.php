<?php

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

//REQUESTS 
$DB->dataSeek($query_tecd, 0);

$arr_grfa = array();

while ($row = $DB->fetchAssoc($query_tecd)) { 
	
	$sql_tec = "
	SELECT DATE_FORMAT(date, '%Y-%m-%d') as data, COUNT(id) as conta1, SUM(case when glpi_tickets.type = 2 then 1 else 0 end) AS conta
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = 0	
	AND DATE_FORMAT( date, '%Y-%m-%d' ) = '".$row['data']."'
	". $entidade ."
	GROUP BY data ";
	
	$query_tec = $DB->doQuery($sql_tec);	
	
	$row_result = $DB->fetchAssoc($query_tec);	
	$v_row_result = $row_result['data'];
	
	if($row_result['conta'] != '') {
		$arr_grfa[$v_row_result] = $row_result['conta'];
	}
	else {
		$arr_grfa[$v_row_result] = 0;
	}	
}

//INCIDENTS
$DB->dataSeek($query_tecd, 0);

$arr_grfi = array();

while ($row = $DB->fetchAssoc($query_tecd))	{ 

	$sql_teci = "
	SELECT DATE_FORMAT(date, '%Y-%m-%d') as data, COUNT(id) as conta1, SUM(case when glpi_tickets.type = 1 then 1 else 0 end) AS conta
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = 0	
	AND DATE_FORMAT( date, '%Y-%m-%d' ) = '".$row['data']."'
	". $entidade ."
	GROUP BY data ";
		
	$query_teci = $DB->doQuery($sql_teci);
	
	$row_result = $DB->fetchAssoc($query_teci);	
	$v_row_result = $row_result['data'];
	
	if($row_result['conta'] != '') {
		$arr_grfi[$v_row_result] = $row_result['conta'];
	}
	else {
		$arr_grfi[$v_row_result] = 0;
	}	
}	

$week_days = array();
$week_labels = array();
$requests_data = array();
$incidents_data = array();

$cursor = strtotime($data_fins);
$last = strtotime($data_inis);

while ($cursor <= $last) {
	$day = date('Y-m-d', $cursor);
	$week_days[] = $day;
	$week_labels[] = date('d M', $cursor);
	$requests_data[] = isset($arr_grfa[$day]) ? (int) $arr_grfa[$day] : 0;
	$incidents_data[] = isset($arr_grfi[$day]) ? (int) $arr_grfi[$day] : 0;
	$cursor = strtotime('+1 day', $cursor);
}

$seriesJson = json_encode(array(
	array(
		'name' => __('Request'),
		'data' => $requests_data
	),
	array(
		'name' => __('Incident'),
		'data' => $incidents_data
	)
), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$labelsJson = json_encode($week_labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var seriesData = __SERIES_DATA__;
	var dayLabels = __DAY_LABELS__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var series = [];

	$.each(seriesData, function (index, def) {
		if (index === 0) {
			series.push({
				name: def.name,
				type: 'bar',
				barMaxWidth: 56,
				itemStyle: {
					borderColor: '#fff',
					borderWidth: 1
				},
				data: def.data
			});
		} else {
			series.push({
				name: def.name,
				type: 'line',
				symbol: 'circle',
				symbolSize: 5,
				lineStyle: {
					width: 2
				},
				data: def.data
			});
		}
	});

	window.dashboardChart('graf7', {
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'cross',
				label: {
					backgroundColor: '#6a7985'
				}
			},
			backgroundColor: '#ffffff',
			borderColor: themeColor('--dashboard-border', '#dce1e7'),
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		legend: {
			top: 6,
			left: 'center',
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		dataZoom: {
			show: false,
			start: 0,
			end: 100
		},
		grid: {
			left: 16,
			right: 24,
			top: 44,
			bottom: 12,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			boundaryGap: true,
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
		series: series
	});
});

</script>
HTML;

$script = str_replace('__SERIES_DATA__', $seriesJson, $script);
$script = str_replace('__DAY_LABELS__', $labelsJson, $script);

echo $script;

?>
