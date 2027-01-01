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


$sql_gid = "SELECT DISTINCT glpi_groups_tickets.`groups_id` AS gid, count(glpi_groups_tickets.id) AS conta
FROM `glpi_groups_tickets` , glpi_tickets, glpi_groups
WHERE glpi_groups_tickets.`groups_id` = glpi_groups.id
AND glpi_groups_tickets.`tickets_id` = glpi_tickets.id
AND glpi_tickets.is_deleted = 0
AND (glpi_tickets.date ".$datas." OR glpi_tickets.closedate ".$datas." )
".$entidade."
GROUP BY gid
ORDER BY conta DESC ";

$query_gid = $DB->doQuery($sql_gid);

$group_rows = array();
while ($row = $DB->fetchAssoc($query_gid)) {
	$group_rows[] = $row;
}

$contador = count($group_rows);

$grp_map = array();
if(count($group_rows) > 0) {

	$gids = array();
	foreach ($group_rows as $row) {
		$gids[] = (int) $row['gid'];
	}

	$query = "SELECT glpi_groups.id AS gid, glpi_groups.name AS name,
	count( glpi_groups_tickets.id ) AS conta,
	SUM(case when glpi_groups_tickets.type = 1 then 1 else 0 end) AS req,
	SUM(case when glpi_groups_tickets.type = 2 then 1 else 0 end) AS tec,
	SUM(case when glpi_groups_tickets.type = 3 then 1 else 0 end) AS obs
	FROM `glpi_groups_tickets` , glpi_tickets, glpi_groups
	WHERE glpi_groups_tickets.`groups_id` = glpi_groups.id
	AND glpi_groups_tickets.`tickets_id` = glpi_tickets.id
	AND glpi_tickets.is_deleted = 0
	AND glpi_groups.id IN (".implode(',', $gids).")
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY glpi_groups.id";

	$result = $DB->doQuery($query);
	while ($row_grp = $DB->fetchAssoc($result)) {
		$grp_map[$row_grp['gid']] = $row_grp;
	}
}

$chartData = array();
foreach ($group_rows as $row) {
	$grupos = $grp_map[$row['gid']] ?? null;
	$chartData[] = array(
		'name' => (string) ($grupos['name'] ?? ''),
		'value' => (int) ($grupos['conta'] ?? 0)
	);
}

$drilldownData = array();
foreach ($group_rows as $row) {
	$grupos = $grp_map[$row['gid']] ?? null;
	$drilldownData[] = array(
		'name' => (string) ($grupos['name'] ?? ''),
		'data' => array(
			array('name' => (string) __('Requester'), 'value' => (int) ($grupos['req'] ?? 0)),
			array('name' => (string) __('Technician'), 'value' => (int) ($grupos['tec'] ?? 0)),
			array('name' => (string) __('Watcher'), 'value' => (int) ($grupos['obs'] ?? 0))
		)
	);
}

$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$drilldownJson = json_encode($drilldownData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

if($contador > 5) {
	$height = 900;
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
	var drilldownData = __DRILLDOWN__;

	var categories = [];
	var values = [];
	var drilldownMap = {};

	$.each(chartData, function (index, item) {
		categories.push(item.name);
		values.push(item.value);
	});

	$.each(drilldownData, function (index, item) {
		drilldownMap[item.name] = item.data;
	});

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var mainChart = window.dashboardChart('graf1', {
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
			name: 'Groups',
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

	if (!mainChart) {
		return;
	}

	var overlay = document.createElement('div');
	overlay.id = 'graf1-drilldown';
	overlay.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;background:#fff;z-index:1000;display:none;';
	document.getElementById('graf1').style.position = 'relative';
	document.getElementById('graf1').appendChild(overlay);

	function buildDrillChart(groupName) {
		var data = drilldownMap[groupName];
		if (!data) {
			return;
		}
		var cats = [];
		var vals = [];
		$.each(data, function (index, item) {
			cats.push(item.name);
			vals.push(item.value);
		});
		window.dashboardChart('graf1-drilldown', {
			title: {
				text: groupName
			},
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
				top: 50,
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
				data: cats,
				axisLabel: {
					color: themeColor('--dashboard-text', '#252b36')
				}
			},
			series: [{
				type: 'bar',
				name: groupName,
				barMaxWidth: 56,
				itemStyle: {
					borderColor: '#fff',
					borderWidth: 1
				},
				data: vals
			}]
		});
	}

	mainChart.on('click', function (params) {
		if (params.componentType === 'series' && params.dataIndex !== undefined) {
			var groupName = categories[params.dataIndex];
			buildDrillChart(groupName);
			overlay.style.display = 'block';
		}
	});

	$(document).on('click', '#graf1-drilldown', function (e) {
		if (e.target === this) {
			overlay.style.display = 'none';
		}
	});
});

</script>
HTML;

$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
$script = str_replace('__DRILLDOWN__', $drilldownJson, $script);
$script = str_replace('__HEIGHT__', (string) $height, $script);

echo $script;