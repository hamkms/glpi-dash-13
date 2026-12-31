<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';

$status = "(5,6)"	;	

$query2 = "
SELECT COUNT(glpi_tickets.id) as tick, glpi_tickets.status as stat
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0 
AND glpi_tickets.status NOT IN ".$status."  
".$entidade."
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")      
GROUP BY glpi_tickets.status
ORDER BY stat  ASC ";

		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2)){ 
	$v_row_result = $row_result['stat'];
	$arr_grf2[$v_row_result] = $row_result['tick'];			
} 
	
$grf2 = array_keys($arr_grf2);
$quant2 = array_values($arr_grf2);

$conta = count($arr_grf2);

$chartData = array();
for($i = 0; $i < $conta; $i++) {
	$chartData[] = array(
		'name' => (string) Ticket::getStatus($grf2[$i]),
		'value' => (int) $quant2[$i]
	);
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var pieData = __CHART_DATA__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('pie1', {
		tooltip: {
			trigger: 'item'
		},
		legend: {
			top: '4%',
			left: 'center',
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		series: [{
			name: __SERIES_NAME__,
			type: 'pie',
			radius: ['40%', '70%'],
			center: ['50%', '58%'],
			avoidLabelOverlap: false,
			itemStyle: {
				borderRadius: 10,
				borderColor: '#fff',
				borderWidth: 2
			},
			label: {
				show: false,
				position: 'center',
				formatter: '{status|{b}}\n{count|{c}}',
				rich: {
					status: {
						fontSize: 12,
						color: themeColor('--dashboard-muted', '#687385'),
						lineHeight: 16,
						width: 132,
						overflow: 'break',
						align: 'center'
					},
					count: {
						fontSize: 32,
						fontWeight: 'bold',
						color: themeColor('--dashboard-text', '#252b36'),
						lineHeight: 38,
						align: 'center'
					}
				}
			},
			emphasis: {
				label: {
					show: true
				}
			},
			labelLine: {
				show: false
			},
			data: pieData
		}]
	});
});

</script>
HTML;

$script = str_replace('__CHART_DATA__', $chartDataJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;
