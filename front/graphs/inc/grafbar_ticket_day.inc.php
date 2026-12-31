<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";	
}	

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";	
}

$query3 = "
SELECT DISTINCT DATE_FORMAT( glpi_tickets.date, '%w' ) AS day_l, COUNT( glpi_tickets.id ) AS conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = '0'
AND (glpi_tickets.date ".$datas." OR glpi_tickets.closedate ".$datas." )
". $entidade ."
GROUP BY day_l
ORDER BY `day_l` ASC
LIMIT 0 , 30 ";

$result3 = $DB->doQuery($query3);

$arr_grf3 = array();
while ($row_result = $DB->fetchAssoc($result3))		
	{ 
	
	    switch ($row_result['day_l']) {
	    case "0": $day = __('Sunday'); break;
	    case "1": $day = __('Monday'); break;
	    case "2": $day = __('Tuesday'); break;
	    case "3": $day = __('Wednesday'); break;
	    case "4": $day = __('Thursday'); break;
	    case "5": $day = __('Friday'); break;
	    case "6": $day = __('Saturday'); break;    
	    }	
	
		$v_row_result = $day;
		$arr_grf3[$v_row_result] = $row_result['conta'];			
	} 
	
$grf3 = array_keys($arr_grf3) ;
$quant3 = array_values($arr_grf3) ;

$labelsJson = json_encode($grf3, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$dataJson = json_encode(array_values(array_map('intval', $quant3)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('Tickets by week day','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var labels = __LABELS__;
	var values = __DATA__;
	var chartTitle = __TITLE__;
	var seriesName = __SERIES_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('grafday', {
		title: {
			text: chartTitle
		},
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'line'
			}
		},
		legend: {
			show: false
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
			data: labels,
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
		series: [{
			type: 'line',
			name: seriesName,
			smooth: true,
			areaStyle: {},
			lineStyle: {
				width: 3
			},
			data: values
		}]
	}, {
		height: 450
	});
});

</script>
HTML;

$script = str_replace('__LABELS__', $labelsJson, $script);
$script = str_replace('__DATA__', $dataJson, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;
		 
?>