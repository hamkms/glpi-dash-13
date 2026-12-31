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
SELECT glpi_entities.name AS name, COUNT( glpi_tickets.id ) AS tick
FROM glpi_tickets
LEFT JOIN glpi_entities ON glpi_tickets.entities_id = glpi_entities.id
WHERE glpi_tickets.is_deleted = '0'
AND glpi_tickets.date ".$datas."
".$entidade."
GROUP BY glpi_entities.name
ORDER BY tick DESC ";

$result3 = $DB->doQuery($query3);

$arr_grf3 = array();
while ($row_result = $DB->fetchAssoc($result3))
{
	$v_row_result = $row_result['name'];
	$arr_grf3[$v_row_result] = $row_result['tick'];
}

$grf3 = array_keys($arr_grf3) ;
$quant3 = array_values($arr_grf3) ;
$soma3 = array_sum($arr_grf3);

$grf_3 = json_encode($grf3, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quant_2 = json_encode(array_map('intval', $quant3), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('Tickets by Entity','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var counts = __DATA__;
	var chartTitle = __TITLE__;
	var seriesName = __SERIES_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('grafent', {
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
			bottom: 60,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: categories,
			axisLabel: {
				rotate: -55,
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
			name: seriesName,
			type: 'bar',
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
			data: counts
		}]
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $grf_3, $script);
$script = str_replace('__DATA__', $quant_2, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;
		?>