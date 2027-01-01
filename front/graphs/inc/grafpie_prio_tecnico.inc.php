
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
SELECT COUNT(glpi_tickets.id) as tick, glpi_tickets.priority AS prio, glpi_tickets_users.users_id AS uid
FROM glpi_tickets_users, glpi_tickets
WHERE glpi_tickets.is_deleted = '0'
AND glpi_tickets.date ".$datas."
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
GROUP BY prio
ORDER BY tick DESC ";
		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2))		
	{ 
	
		$priority = $row_result['prio'];
		
		if($priority == 1) {
			$prio_name = _x('priority', 'Very low'); }
		
		if($priority == 2) {
			$prio_name = _x('priority', 'Low'); }
			
		if($priority == 3) {
			$prio_name = _x('priority', 'Medium'); } 		
			
		if($priority == 4) {	
			$prio_name = _x('priority', 'High'); }
			
		if($priority == 5) {
			$prio_name = _x('priority', 'Very high'); } 	
			
		if($priority == 6) {
			$prio_name = _x('priority', 'Major'); } 	
	
		$v_row_result = $prio_name;
		$arr_grf2[$v_row_result] = $row_result['tick'];			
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

	window.dashboardChart('graf_prio', {
		title: {
			text: " . dashboard_js_string(__('Tickets by Priority','dashboard')) . "
		},
		tooltip: {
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
