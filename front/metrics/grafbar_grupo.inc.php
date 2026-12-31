<?php
require_once __DIR__ . '/../inc/auth_gate.php';

global $DB;

$query3 = 
"SELECT count(glpi_tickets.id) AS conta, glpi_users.firstname AS name, glpi_users.realname AS sname
FROM `glpi_tickets_users`, glpi_tickets, glpi_users
WHERE glpi_tickets.id = glpi_tickets_users.`tickets_id`
AND glpi_tickets_users.`users_id` = glpi_users.id
AND glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
".$period."
".$entidade."
GROUP BY glpi_users.name
ORDER BY conta DESC
LIMIT 5";

$result3 = $DB->doQuery($query3);

$arr_grf3 = array();
while ($row_result = $DB->fetchAssoc($result3)){
	$v_row_result = $row_result['name'] ." ".$row_result['sname'];
	$arr_grf3[$v_row_result] = $row_result['conta'];
}

$grf3 = array_keys($arr_grf3) ;
$quant3 = array_values($arr_grf3) ;
$soma3 = array_sum($arr_grf3);

$grf_3 = json_encode($grf3, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quant_2 = implode(',',$quant3);

echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	window.dashboardChart('grafsat', {
		xAxis: {
			max: 'dataMax'
		},
		yAxis: {
			type: 'category',
			data: $grf_3,
			inverse: true,
			animationDuration: 300,
			animationDurationUpdate: 300,
			axisLabel: {
				color: '#A0A0A0',
				width: 110,
				overflow: 'truncate'
			}
		},
		grid: {
			left: 10,
			right: 40,
			top: 30,
			bottom: 10,
			containLabel: true
		},
		series: [{
			realtimeSort: true,
			name: '".__('Tickets','dashboard')."',
			type: 'bar',
			data: [$quant_2],
			itemStyle: {
				borderColor: '#A0A0A0',
				borderWidth: 1
			},
			label: {
				show: true,
				position: 'right',
				valueAnimation: true,
				color: '#A0A0A0'
			}
		}],
		legend: {
			show: false
		},
		animationDuration: 0,
		animationDurationUpdate: 3000,
		animationEasing: 'linear',
		animationEasingUpdate: 'linear'
	}, { height: 240 });

});

</script>";

   echo '</div>';

	?>