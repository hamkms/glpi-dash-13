<?php
require_once __DIR__ . '/../inc/auth_gate.php';

if($id_grp != '') {

	$query2 = "
	SELECT glpi_requesttypes.name AS request, count( glpi_tickets.id ) AS total
	FROM `glpi_groups_tickets`, glpi_tickets, glpi_groups, glpi_requesttypes
	WHERE glpi_groups_tickets.`groups_id` = ".$id_grp."
	AND glpi_groups_tickets.`groups_id` = glpi_groups.id
	AND glpi_groups_tickets.`tickets_id` = glpi_tickets.id
	AND glpi_tickets.is_deleted = 0
	AND glpi_tickets.`requesttypes_id` = glpi_requesttypes.id
	$period
	$entidade
	GROUP BY request
	ORDER BY total DESC ";
}

else {
	$query2 = "
	SELECT glpi_requesttypes.name AS request, count( glpi_tickets.id ) AS total
	FROM `glpi_tickets`, glpi_requesttypes
	WHERE glpi_tickets.is_deleted =0
	AND glpi_tickets.`requesttypes_id` = glpi_requesttypes.id
	$period
	$entidade
	GROUP BY request
	ORDER BY total DESC ";
}
		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();

while ($row_result = $DB->fetchAssoc($result2))		
{ 
	$v_row_result = $row_result['request'];
	$arr_grf2[$v_row_result] = $row_result['total'];			
} 
	
$grf2 = array_keys($arr_grf2);
$quant2 = array_values($arr_grf2);

$conta = count($arr_grf2);


$chartData = array();
for($i = 0; $i < $conta; $i++) {
	$chartData[] = array(
		'name' => (string) $grf2[$i],
		'value' => (int) $quant2[$i],
		'selected' => $i === 0
	);
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
echo "
<script type='text/javascript'>

$(function () {

	window.dashboardChart('cf-funnel-1', {
		title: {
			text: ''
		},
		tooltip: {
			trigger: 'item'
		},
		legend: {
			orient: 'vertical',
			left: 'left',
			top: 'middle'
		},
		series: [{
			name: '".__('Tickets','dashboard')."',
			type: 'pie',
			radius: '50%',
			center: ['62%', '50%'],
			data: " . $chartDataJson . ",
			emphasis: {
				itemStyle: {
					shadowBlur: 10,
					shadowOffsetX: 0,
					shadowColor: 'rgba(0, 0, 0, 0.5)'
				}
			}
		}]
	}, { height: 250 });
});

</script>"; 
		?>
