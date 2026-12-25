<?php
global $DB;

if($data_ini == $data_fin) {
$datas = "LIKE '".$data_ini."%'";
}

else {
$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}


//satisfaction %
$query_sat = "
SELECT DATE_FORMAT(date, '%b-%y') as month_l,  DATE_FORMAT(date, '%y-%m') as month, avg( `glpi_ticketsatisfactions`.satisfaction ) AS media
FROM glpi_tickets, `glpi_ticketsatisfactions` , glpi_tickets_users, glpi_users
WHERE glpi_tickets.is_deleted = '0'
AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets.id
AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets_users.tickets_id
AND `glpi_users`.id = glpi_tickets_users.users_id
AND glpi_tickets_users.type = 2
AND glpi_users.id = ".$id_tec."
AND glpi_tickets.date ".$datas."
GROUP BY month
ORDER BY `month` ASC
";

$result = $DB->doQuery($query_sat);

//array with satisfaction average
$arr_grfsat = array();

while ($row_result = $DB->fetchAssoc($result))
	{
		$v_row_result = $row_result['month_l'];
		$arr_grfsat[$v_row_result] = round(($row_result['media']/5)*100,1);
	}


$grfsat = array_keys($arr_grfsat) ;
$quantsat = array_values($arr_grfsat);

$labelsJson = json_encode($grfsat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$dataJson = json_encode(array_map('floatval', $quantsat), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$titleJson = json_encode(__('Satisfaction','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Satisfaction','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var monthLabels = __LABELS__;
	var satisfactionData = __DATA__;
	var chartTitle = __TITLE__;
	var seriesName = __SERIES_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf_sat', {
		title: {
			text: chartTitle
		},
		tooltip: {
			confine: true,
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			},
			formatter: function (items) {
				if (!items || !items.length) {
					return '';
				}
				var text = items[0].axisValueLabel || items[0].name || '';
				for (var i = 0; i < items.length; i++) {
					text += '<br/>' + items[i].marker + ' ' + items[i].seriesName + ': ' + items[i].value + ' %';
				}
				return text;
			}
		},
		legend: {
			bottom: 0,
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		grid: {
			left: 16,
			right: 24,
			top: 64,
			bottom: 56,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: monthLabels,
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		yAxis: {
			type: 'value',
			min: 0,
			max: 100,
			axisLabel: {
				formatter: '{value} %',
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: [{
			name: seriesName,
			type: 'bar',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			label: {
				show: true,
				position: 'top',
				formatter: '{c} %',
				color: themeColor('--dashboard-text', '#252b36')
			},
			data: satisfactionData
		}]
	});
});

</script>
HTML;

$script = str_replace('__LABELS__', $labelsJson, $script);
$script = str_replace('__DATA__', $dataJson, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;

?>