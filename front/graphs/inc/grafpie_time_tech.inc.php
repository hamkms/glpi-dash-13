<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
require_once __DIR__ . '/../../inc/query_helpers.php';
global $DB;

$querydays = "
SELECT count(glpi_tickets.id) AS chamados , DATEDIFF( glpi_tickets.solvedate, glpi_tickets.date ) AS days
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.solvedate IS NOT NULL
AND glpi_tickets.is_deleted = 0
AND glpi_tickets.id = glpi_tickets_users.tickets_id
AND glpi_tickets_users.type = 2
GROUP BY days ";
		
$resultdays = $DB->doQuery($querydays);

$arr_keys = array();
$arr_days = array();

while ($row_result = $DB->fetchAssoc($resultdays)) { 
	$v_row_result = $row_result['days'];
	$arr_days[$v_row_result] = 0;						
}

$conta = count($arr_days);

if( $conta < 9) {
	for($i=$conta; $i < 9; $i++) {		
		$arr_days[$i] = 0;			
	}	
}	


$query2 = "
SELECT count(glpi_tickets.id) AS chamados , DATEDIFF( glpi_tickets.solvedate, glpi_tickets.date ) AS days
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.solvedate IS NOT NULL
AND glpi_tickets.is_deleted = 0
AND glpi_tickets.id = glpi_tickets_users.tickets_id
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.users_id = ".$_SESSION['glpiID']."
AND glpi_tickets.date ".$datas."
".$entidade_age."
GROUP BY days ";
		
$result2 = $DB->doQuery($query2);

while ($row_result = $DB->fetchAssoc($result2)){ 	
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

	window.dashboardChart('graf_time1', {
		title: {
			text: " . dashboard_js_string(__('Ticket Solving Period','dashboard')) . "
		},
		tooltip: {
			confine: true,
			trigger: 'item',
			formatter: function (p) {
				return p.name + ': <b>' + p.value + ' - (' + p.percent.toFixed(1) + '%)</b>';
			}
		},
		legend: {
			bottom: 0
		},
		series: [{
			type: 'pie',
			name: '".__('Tickets','dashboard')."',
			radius: ['22.3%', '42.5%'],
			center: ['50%', '55%'],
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
