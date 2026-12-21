<?php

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
echo "
<script type='text/javascript'>

$(function () {

	window.dashboardChart('graf9', {
		title: {
			text: ''
		},
		tooltip: {
			trigger: 'item',
			formatter: function (p) {
				return p.seriesName + ': <b>' + p.value + ' - (' + p.percent.toFixed(1) + '%)</b>';
			}
		},
		legend: {
			orient: 'vertical',
			right: 10,
			top: 'middle'
		},
		series: [{
			type: 'pie',
			name: '".__('Tickets','dashboard')."',
			radius: ['23.6%', '45%'],
			center: ['40%', '50%'],
			selectedMode: 'single',
			label: {
				position: 'outside',
				formatter: function (p) {
					return p.value + ' - (' + p.percent.toFixed(1) + '%)';
				}
			},
			labelLine: {
				show: true
			},
			data: " . $chartDataJson . "
		}]
	});
});

</script>";
		?>
