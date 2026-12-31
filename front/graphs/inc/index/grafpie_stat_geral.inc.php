<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';

require_once __DIR__ . '/../../../inc/functions.php';

if(!empty($_POST['submit']))
{
	list($data_ini, $data_fin) = dashboard_sanitize_dates(
		isset($_POST['date1']) ? $_POST['date1'] : '',
		isset($_POST['date2']) ? $_POST['date2'] : '',
		date("Y-m-01"),
		date("Y-m-d")
	);
}

else {
	$data_ini = date("Y-m-01");
	$data_fin = date("Y-m-d");
}    

$month = date("Y-m");
$datahoje = date("Y-m-d"); 

$query2 = "
SELECT COUNT(glpi_tickets.id) as tick, glpi_tickets.status as stat
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0  
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")             
GROUP BY glpi_tickets.status
ORDER BY stat  ASC ";
		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2))		
{ 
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
		'value' => (int) $quant2[$i],
		'selected' => $i === 0
	);
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	window.dashboardChart('pie2', {
		title: {
			text: '".__('Tickets by Status','dashboard')."'
		},
		tooltip: {
			trigger: 'item',
			formatter: function (p) {
				return p.name + ': <b>' + p.percent.toFixed(1) + '%</b>';
			}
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
