<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
$datas = "LIKE '".$data_ini."%'";
}

else {
$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}

$query4 = "
SELECT glpi_itilcategories.completename as cat_name, COUNT(glpi_tickets.id) as cat_tick, glpi_itilcategories.id
FROM  glpi_groups_tickets, glpi_tickets
LEFT JOIN glpi_itilcategories
ON glpi_itilcategories.id = glpi_tickets.itilcategories_id
WHERE glpi_tickets.is_deleted = '0'
AND glpi_groups_tickets.`groups_id` = ".$id_grp."
AND glpi_groups_tickets.`tickets_id` = glpi_tickets.id
AND glpi_tickets.date ".$datas."
". $entidade_and ."
GROUP BY glpi_itilcategories.id
ORDER BY `cat_tick` DESC
LIMIT 5 ";

$result4 = $DB->doQuery($query4);

$arr_grf4 = array();
while ($row_result = $DB->fetchAssoc($result4))	{
	$v_row_result = $row_result['cat_name']." (".$row_result['id'].")";
	$arr_grf4[$v_row_result] = $row_result['cat_tick'];
}

$grf4 = array_keys($arr_grf4) ;
$quant4 = array_values($arr_grf4) ;
$soma4 = array_sum($arr_grf4);

$grf_3a = json_encode($grf4, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quant_2a = json_encode(array_map('intval', $quant4), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode('Top 5 - "' . __('Tickets by Category','dashboard') . '"', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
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

	window.dashboardChart('graf4', {
		title: {
			text: chartTitle
		},
		tooltip: {
			confine: true,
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
			right: 32,
			top: 48,
			bottom: 16,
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
			name: seriesName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 32,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			label: {
				show: true,
				position: 'right',
				color: themeColor('--dashboard-text', '#252b36')
			},
			data: counts
		}]
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $grf_3a, $script);
$script = str_replace('__DATA__', $quant_2a, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;