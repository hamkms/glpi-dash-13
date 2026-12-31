<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';

$querydays = "
SELECT count( id ) AS chamados , DATEDIFF( solvedate, date ) AS days
FROM glpi_tickets
WHERE solvedate IS NOT NULL
AND is_deleted = 0
GROUP BY days ";
		
$resultdays = $DB->doQuery($querydays);

$arr_keys = array();
$arr_days = array();

while ($row_result = $DB->fetchAssoc($resultdays)) { 
	$v_row_result = $row_result['days'];
	$arr_days[$v_row_result] = 0;						
}

$conta = count($arr_days);

if( $conta < 7) {
	for($i=$conta; $i < 7; $i++) {		
		$arr_days[$i] = 0;			
	}	
}

$query2 = "
SELECT count( id ) AS chamados , DATEDIFF( solvedate, date ) AS days
FROM glpi_tickets
WHERE solvedate IS NOT NULL
AND is_deleted = 0
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")     
".$entidade."
GROUP BY days ";

$result2 = $DB->doQuery($query2);

$arr_keys = array();

while ($row_result = $DB->fetchAssoc($result2)) {
	$v_row_result = $row_result['days'];
	$arr_keys[$v_row_result] = $row_result['chamados'];
}

$arr_tick = array_merge($arr_keys,$arr_days);
	
$days = array_keys($arr_tick);
$keys = array_keys($arr_tick);

$arr_more8 = array_slice($arr_keys,8);
$more8 = array_sum($arr_more8);

$quant2 = array_values($arr_tick);

array_push($quant2,$more8);

$conta_q = count($quant2)-1;

$timeLabels = array(
	'< 1 ' . __('day','dashboard'),
	'1 ' . __('day','dashboard'),
	'2 ' . __('days','dashboard'),
	'3 ' . __('days','dashboard'),
	'4 ' . __('days','dashboard'),
	'5 ' . __('days','dashboard'),
	'6 ' . __('days','dashboard'),
	'7 ' . __('days','dashboard'),
	'8+ ' . __('days','dashboard')
);
$timeValues = array($quant2[0] ?? 0, $quant2[1] ?? 0, $quant2[2] ?? 0, $quant2[3] ?? 0, $quant2[4] ?? 0, $quant2[5] ?? 0, $quant2[6] ?? 0, $quant2[7] ?? 0, $quant2[$conta_q] ?? 0);
$chartData = array();
for($i = 0; $i < 9; $i++) {
	$val = (int) $timeValues[$i];
	if($val > 0) {
		$chartData[] = array('name' => $timeLabels[$i], 'value' => $val);
	}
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

	window.dashboardChart('graf9', {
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
				formatter: '{day|{b}}\n{count|{c}}',
				rich: {
					day: {
						fontSize: 12,
						color: themeColor('--dashboard-muted', '#687385'),
						lineHeight: 16,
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
		?>
