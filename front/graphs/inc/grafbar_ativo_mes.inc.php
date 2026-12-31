
<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB, $CFG_GLPI;

if($data_ini == $data_fin) {
$datas = "LIKE '".$data_ini."%'";
}

else {
$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}

$limite = 25;
if(isset($_REQUEST['limite'])) {
	$limite = (int) $_REQUEST['limite'];
	if ($limite < 1) {
		$limite = 1;
	}
	if ($limite > 100) {
		$limite = 100;
	}
}

# entity
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');

if($sel_ent == '' || $sel_ent == -1) {
	//get user entities
	$entities = $_SESSION['glpiactiveentities'];
	$ent = implode(",",$entities);

	$entidade = "AND gt.entities_id IN (".$ent.")";
}
else {
	$entidade = "AND gt.entities_id IN (".$sel_ent.")";
}

$sql_grp = "
SELECT gi.id AS id, gi.name AS name, count(gt.id) AS conta
FROM glpi_tickets gt, glpi_". strtolower($type)."s gi, glpi_items_tickets git
WHERE git.itemtype = '".$type."'
AND git.items_id = gi.id
AND gt.is_deleted = 0
AND git.tickets_id = gt.id
AND gt.date ".$datas."
".$entidade."
GROUP BY gi.name
ORDER BY conta DESC
LIMIT ".$limite." ";

$query_grp = $DB->doQuery($sql_grp);

$rows = array();
while ($row = $DB->fetchAssoc($query_grp)) {
	$rows[] = array(
		'name' => (string) $row['name'],
		'value' => (int) $row['conta']
	);
}

if (count($rows) > 0) {

	$chartDataJson = json_encode($rows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$titleJson = json_encode(ucfirst($type), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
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

	window.dashboardChart('graf1', {
		title: {
			text: chartTitle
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
		height: 800
	});
});

</script>
HTML;

	$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
	$script = str_replace('__TITLE__', $titleJson, $script);
	$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

	echo $script;
}
?>
