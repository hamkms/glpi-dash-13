<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}

$sql_grpb = "
SELECT `glpi_groups_users`.`users_id` AS uid, `glpi_users`.`firstname` AS name ,`glpi_users`.`realname` AS sname, count(glpi_tickets_users.id) AS conta
FROM `glpi_groups_users`, glpi_tickets_users, glpi_users, glpi_tickets, glpi_groups_tickets
WHERE glpi_groups_tickets.groups_id = ".$id_grp."
AND glpi_tickets_users.users_id = glpi_groups_users.users_id
AND glpi_tickets_users.users_id = glpi_users.id
AND glpi_tickets.id = glpi_tickets_users.tickets_id
AND glpi_tickets.id = glpi_groups_tickets.tickets_id
AND glpi_groups_users.groups_id = glpi_groups_tickets.groups_id
AND glpi_tickets.date ".$datas."
AND glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
". $entidade_and ."
GROUP BY uid
ORDER BY conta DESC
LIMIT 10 ";

$query_grp_b = $DB->doQuery($sql_grpb);

$rows = array();
while ($grupo = $DB->fetchAssoc($query_grp_b)) {
	$rows[] = array(
		'name' => $grupo['name'] . ' ' . $grupo['sname'],
		'value' => (int) $grupo['conta']
	);
}

$chartDataJson = json_encode($rows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('Tickets','dashboard') . ' ' . __('by Technician','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var chartData = __CHART_DATA__;
	var chartTitle = __TITLE__;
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

	window.dashboardChart('graf_user', {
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
		height: 550
	});
});

</script>
HTML;

$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;
?>
