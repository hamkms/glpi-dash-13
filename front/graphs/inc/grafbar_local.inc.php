<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}


# entity
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');

if($sel_ent == '' || $sel_ent == -1) {
	//$sel_ent = 0;
	$entities = $_SESSION['glpiactiveentities'];
	$ent = implode(",",$entities);

	$entidade = "AND glpi_tickets.entities_id IN (".$ent.") ";
}

else {
	$entidade = "AND glpi_tickets.entities_id IN (".$sel_ent.") ";  //OR glpi_locations.is_recursive = 1
}


$sql_tec = "
SELECT count( glpi_tickets.id ) AS conta, glpi_locations.id AS loc_id, glpi_locations.completename AS name
FROM glpi_locations, glpi_tickets
WHERE glpi_tickets.locations_id = glpi_locations.id
AND glpi_tickets.is_deleted = 0
AND glpi_tickets.date ".$datas."
".$entidade."
GROUP BY loc_id
ORDER BY conta DESC ";

$query_tec = $DB->doQuery($sql_tec);

$contador = $DB->numrows($query_tec);

$chartData = array();
while ($row = $DB->fetchAssoc($query_tec)) {
	$chartData[] = array(
		'name' => (string) $row['name'],
		'value' => (int) $row['conta']
	);
}

$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

if($contador > 9) {
	$height = 1100;
}
else {
	$height = 500;
}

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var chartData = __CHART_DATA__;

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
		legend: {
			show: false
		},
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		grid: {
			left: 16,
			right: 30,
			top: 30,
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
			name: 'Tickets',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: values
		}]
	}, {
		height: __HEIGHT__
	});
});

</script>
HTML;

$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
$script = str_replace('__HEIGHT__', (string) $height, $script);

echo $script;