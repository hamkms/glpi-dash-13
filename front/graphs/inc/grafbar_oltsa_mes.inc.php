<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";	
}	

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";	
}


#entity
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');

if($sel_ent == '' || $sel_ent == -1) {
	//get user entities
	$entities = $_SESSION['glpiactiveentities'];
	$ent = implode(",",$entities);

	$entidade = "AND glpi_tickets.entities_id IN (".$ent.")";
}
else {
	$entidade = "AND glpi_tickets.entities_id IN (".$sel_ent.")";
}

$olatype = 1;		

$query3 = "
SELECT count( glpi_tickets.id ) AS conta, glpi_olas.name
FROM glpi_tickets, glpi_items_olas, glpi_olas
WHERE glpi_items_olas.items_id = glpi_tickets.id
AND glpi_items_olas.itemtype = 'Ticket'
AND glpi_items_olas.ola_type = ".$olatype."
AND glpi_olas.id = glpi_items_olas.olas_id
AND glpi_tickets.is_deleted = 0
AND glpi_tickets.date ".$datas."
".$entidade."
GROUP BY glpi_olas.id
ORDER BY conta DESC ";

$result3 = $DB->doQuery($query3);

$rows = array();
while ($row_result = $DB->fetchAssoc($result3)) { 
	$rows[] = array(
		'name' => (string) $row_result['name'],
		'value' => (int) $row_result['conta']
	);
}

if (count($rows) > 0) {

	$chartDataJson = json_encode($rows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

	$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var chartData = __CHART_DATA__;
	var seriesName = __SERIES_NAME__;

	var categories = [];
	var values = [];

	$.each(chartData, function (index, item) {
		categories.push(item.name);
		values.push(item.value);
	});

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf1', {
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
			top: 20,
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
		height: 550
	});
});

</script>
HTML;

	$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
	$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

	echo $script;
}
?>