
<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
require_once __DIR__ . '/../../inc/query_helpers.php';
global $DB;

if($data_ini == $data_fin) {
$datas = "LIKE '".$data_ini."%'";	
}	

else {
$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";	
}

//problems
$query_p = "
SELECT COUNT(glpi_problems.id) as total
FROM glpi_problems, glpi_problems_users
WHERE glpi_problems.is_deleted = 0     
AND glpi_problems_users.users_id = ".$id_tec."
AND glpi_problems_users.type = 2
AND glpi_problems.id = glpi_problems_users.problems_id
AND glpi_problems.date ".$datas." 
 ";		
 
$result_p = $DB->doQuery($query_p);
$problems = $DB->fetchAssoc($result_p);


//tickets by type
$query2 = "
SELECT COUNT(glpi_tickets.id) AS tick, glpi_tickets.type AS tipo
FROM glpi_tickets_users, glpi_tickets
WHERE glpi_tickets.is_deleted = '0'
AND glpi_tickets.date ".$datas."
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
GROUP BY glpi_tickets.type
ORDER BY tipo  ASC    
";

		
$result2 = $DB->doQuery($query2);

$arr_grft2 = array();
while ($row_result = $DB->fetchAssoc($result2))		
	{ 			
	$v_row_result = $row_result['tipo'];
	$arr_grft2[$v_row_result] = $row_result['tick'];			
	} 
	
$grft2 = array_keys($arr_grft2);

$quantt2 = array_values($arr_grft2);

$conta = count($arr_grft2);


if($conta == 1) {

	if($grft2[0] == 1) {		
		$grft2[0] = __('Incident'); 
		}
		
	if($grft2[0] == 2) {		
		$grft2[0] = __('Request'); 
		}	
	if($problems['total'] != 0) {	
		$grft2[1] = __('Problem'); 
		$quantt2[1] = $problems['total'];
	}	
}


if($conta > 1) {
	$grft2[0] = __('Incident'); 
	$grft2[1] = __('Request');
	$grft2[2] = __('Problem'); 
	$quantt2[2] = $problems['total']; 		
}

	
$chartData = array();
for($i = 0; $i < $conta; $i++) {
	$chartData[] = array(
		'name' => (string) $grft2[$i],
		'value' => (int) $quantt2[$i],
		'selected' => $i === 0
	);
}
if($conta > 1) {
	$chartData[] = array(
		'name' => (string) $grft2[$conta],
		'value' => (int) $quantt2[$conta],
		'selected' => false
	);
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
echo "
<script type='text/javascript'>

$(function () {

	window.dashboardChart('graf_tipo', {
		title: {
			text: " . dashboard_js_string(__('Tickets','dashboard') . ' ' . __('by Type','dashboard')) . "
		},
		tooltip: {
			confine: true,
			trigger: 'item',
			formatter: function (p) {
				return p.name + ': <b>' + p.percent.toFixed(1) + '%</b>';
			}
		},
		legend: {
			bottom: 0,
			left: 'center'
		},
		series: [{
			type: 'pie',
			name: '".__('Tickets','dashboard')."',
			radius: '42.5%',
			center: ['50%', '55%'],
			selectedMode: 'single',
			label: {
				position: 'outside',
				formatter: function (p) {
					return p.value + ' - ( ' + p.percent.toFixed(1) + '% )';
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
