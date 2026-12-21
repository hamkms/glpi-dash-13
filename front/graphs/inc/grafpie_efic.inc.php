
<?php
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";	
}	

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";	
}

//problems
$query_p = "
SELECT COUNT(id) as id
FROM glpi_problems
WHERE glpi_problems.is_deleted = 0     
AND glpi_problems.date ".$datas."
AND glpi_problems.entities_id = ".$id_ent." 
 ";		
 
$result_p = $DB->doQuery($query_p);
$problems = $DB->fetchAssoc($result_p);

//tickets by type
$query2 = "
SELECT COUNT(glpi_tickets.id) as tick, glpi_tickets.type AS tipo
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0     
AND glpi_tickets.date ".$datas."
AND glpi_tickets.entities_id = ".$id_ent." 
GROUP BY glpi_tickets.type
ORDER BY type  ASC ";
		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2))		
{ 
	$v_row_result = $row_result['tipo'];
	$arr_grf2[$v_row_result] = $row_result['tick'];			
} 
	
//$grf2 = array_keys($arr_grf2);
$grf2 = array(__('Incident'),__('Request'),__('Problem'));

$quant2 = array_values($arr_grf2);
$quant2[2] = $problems['id'];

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

	window.dashboardChart('graf2', {
		title: {
			text: '".__('Tickets by Type','dashboard')."'
		},
		tooltip: {
			trigger: 'item',
			formatter: function (p) {
				return p.seriesName + ': <b>' + p.percent.toFixed(1) + '%</b>';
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
		
/*

SELECT COUNT(glpi_tickets.id) as tick, glpi_tickets.type
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0     
AND glpi_tickets.date ".$datas." 
GROUP BY glpi_tickets.type
ORDER BY type  ASC

*/
		?>
