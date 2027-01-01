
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

$query2 = "
SELECT glpi_requesttypes.name AS request, count( glpi_tickets.id ) AS total
FROM `glpi_tickets`, glpi_requesttypes, glpi_tickets_users
WHERE glpi_tickets.is_deleted =0
AND glpi_tickets.date ".$datas."
AND glpi_tickets.`requesttypes_id` = glpi_requesttypes.id
".$entidade_age."
AND glpi_tickets_users.users_id = ".$_SESSION['glpiID']."
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
GROUP BY request
ORDER BY total DESC";
		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();

while ($row_result = $DB->fetchAssoc($result2)) { 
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

	window.dashboardChart('graf_source', {
		title: {
			text: " . dashboard_js_string(__('Tickets by Source','dashboard')) . "
		},
		tooltip: {
			confine: true,
			trigger: 'item',
			formatter: function (p) {
				return p.name + ': <b>' + p.percent.toFixed(1) + '%</b>';
			}
		},
		legend: {
			bottom: 0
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
