<?php
global $DB;


$sql_loc = "SELECT COUNT(id) AS id FROM `glpi_locations` ";

$result_loc = $DB->doQuery($sql_loc);
$num_loc = $DB->fetchAssoc($result_loc);


//echo '<div id="graf3" class="span12" >';

if($data_ini == $data_fin) {
$datas = "LIKE '".$data_ini."%'";	
}	

else {
$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";	
}

$query3 = "
SELECT count( glpi_tickets.id ) AS conta, glpi_tickets_users.`users_id` AS id, glpi_users.firstname AS name, glpi_users.realname AS sname
FROM `glpi_tickets_users`, glpi_tickets , glpi_users
WHERE glpi_tickets.id = glpi_tickets_users.`tickets_id`
AND glpi_tickets.locations_id = ".$id_loc."  
AND glpi_tickets.date ".$datas."
AND glpi_tickets_users.type = 1
AND glpi_tickets_users.`users_id` NOT IN (SELECT DISTINCT users_id FROM glpi_tickets_users WHERE glpi_tickets_users.type=2)
AND glpi_tickets.is_deleted = 0
AND glpi_users.id = glpi_tickets_users.`users_id`
GROUP BY `users_id`
ORDER BY conta DESC
LIMIT 10
";

$result3 = $DB->doQuery($query3);

$arr_grf3 = array();
while ($row_result = $DB->fetchAssoc($result3)){ 
	$v_row_result = $row_result['name']. " ".$row_result['sname'];
	$arr_grf3[$v_row_result] = $row_result['conta'];			
} 
	
$grf3 = array_keys($arr_grf3) ;
$quant3 = array_values($arr_grf3) ;
$soma3 = array_sum($arr_grf3);


$grf_3 = json_encode($grf3, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quant_2 = json_encode(array_map('intval', $quant3), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('TOP 10 - Requester','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var values = __VALUES__;
	var chartTitle = __TITLE__;
	var seriesName = __SERIES_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf3', {
		title: {
			text: chartTitle
		},
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		legend: {
			show: false
		},
		grid: {
			left: 16,
			right: 30,
			top: 64,
			bottom: 30,
			containLabel: true
		},
		xAxis: {
			type: 'value',
			min: 0,
			minInterval: 1,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		yAxis: {
			type: 'category',
			data: categories,
			inverse: true,
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		series: [{
			type: 'bar',
			name: seriesName,
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			label: {
				show: true,
				color: themeColor('--dashboard-text', '#252b36')
			},
			data: values
		}]
	}, {
		height: 450
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $grf_3, $script);
$script = str_replace('__VALUES__', $quant_2, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;
?>
