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
	//get user entities
	$entities = $_SESSION['glpiactiveentities'];
	$ent = implode(",",$entities);

	$entidade = "AND glpi_tickets.entities_id IN (".$ent.")";
}

else {
	$entidade = "AND glpi_tickets.entities_id IN (".$sel_ent.")";
}

$sql_tec = "
SELECT count( glpi_tickets.id ) AS conta,  glpi_tickets_users.`users_id` AS id, glpi_users.firstname AS name, glpi_users.realname AS sname
FROM glpi_tickets
INNER JOIN glpi_tickets_users
   ON glpi_tickets_users.tickets_id = glpi_tickets.id
   AND glpi_tickets_users.type = 1
INNER JOIN glpi_users
   ON glpi_users.id = glpi_tickets_users.users_id
WHERE glpi_tickets.date ".$datas."
AND glpi_tickets.is_deleted = '0' 
".$entidade."
GROUP BY `users_id`
ORDER BY conta DESC 
LIMIT 40";

$query_tec = $DB->doQuery($sql_tec);

$contador = $DB->numrows($query_tec);

$chartData = array();
while ($row = $DB->fetchAssoc($query_tec)) {
	$name = $row['name'] . ' ' . $row['sname'];
	$chartData[] = array(
		'name' => (string) $name,
		'value' => (int) $row['conta'],
		'id' => (int) $row['id']
	);
}

$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$dateIniJson = json_encode($data_ini, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$dateFinJson = json_encode($data_fin, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

if($contador > 9) {
	$height = 1000;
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
	var dateIni = __DATE_INI__;
	var dateFin = __DATE_FIN__;

	var categories = [];
	var values = [];
	var ids = [];

	$.each(chartData, function (index, item) {
		categories.push(item.name);
		values.push(item.value);
		ids.push(item.id);
	});

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var chart = window.dashboardChart('graf1', {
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
			colorBy: 'data',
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

	if (chart) {
		chart.on('click', function (params) {
			if (params.componentType === 'series' && params.dataIndex !== undefined) {
				var userId = ids[params.dataIndex];
				window.open('../reports/rel_usuario.php?con=1&sel_tec=' + userId + '&date1=' + dateIni + '&date2=' + dateFin, '_blank');
			}
		});
	}
});

</script>
HTML;

$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
$script = str_replace('__DATE_INI__', $dateIniJson, $script);
$script = str_replace('__DATE_FIN__', $dateFinJson, $script);
$script = str_replace('__HEIGHT__', (string) $height, $script);

echo $script;