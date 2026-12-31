<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}

//satisfaction
$query_sat = "SELECT glpi_users.firstname AS name, glpi_users.realname AS sname, COUNT( glpi_tickets.id ) AS conta, avg(glpi_ticketsatisfactions.satisfaction) AS media
FROM glpi_tickets, `glpi_ticketsatisfactions`, glpi_tickets_users, glpi_users
WHERE glpi_tickets.is_deleted = '0'
AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets.id
AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets_users.tickets_id
AND `glpi_users`.id = glpi_tickets_users.users_id
AND glpi_tickets_users.type = 2
AND glpi_ticketsatisfactions.date_answered ".$datas."
AND glpi_ticketsatisfactions.satisfaction <> 'NULL'
".$entidade."
GROUP BY name
ORDER BY media DESC";

$result = $DB->doQuery($query_sat);
$contador = $DB->numrows($result);


//array with satisfaction average
$arr_grfsat = array();

while ($row_result = $DB->fetchAssoc($result))	{
	$v_row_result = $row_result['name']." ".$row_result['sname'];
	$arr_grfsat[$v_row_result] = round(($row_result['media']*100)/5,1);
}


$grfsat = array_keys($arr_grfsat) ;
$quantsat = array_values($arr_grfsat);

$grf_3 = json_encode($grfsat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantsat2 = json_encode(array_map('floatval', $quantsat), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('Satisfaction','dashboard') . ' ' . __('by Technician','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Satisfaction','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);


if($contador >= 1) {

//chart height
if($contador > 15) {	
	$height = '950';	
}
else {
	$height = '700';
}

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

	window.dashboardChart('graf_sat_tec', {
		title: {
			text: chartTitle
		},
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			},
			valueFormatter: function (value) {
				return value + ' %';
			}
		},
		grid: {
			left: 16,
			right: 40,
			top: 64,
			bottom: 30,
			containLabel: true
		},
		xAxis: {
			type: 'value',
			min: 0,
			max: 100,
			axisLabel: {
				formatter: '{value} %',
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
				formatter: function (params) {
					return Math.round(params.value) + ' %';
				},
				color: themeColor('--dashboard-text', '#252b36')
			},
			data: values
		}]
	}, {
		height: __HEIGHT__
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $grf_3, $script);
$script = str_replace('__VALUES__', $quantsat2, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);
$script = str_replace('__HEIGHT__', $height, $script);

echo $script;

}
		?>
