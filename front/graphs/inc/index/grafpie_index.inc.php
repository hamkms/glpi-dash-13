<?php

$status = "(5,6)"	;	

$query2 = "
SELECT COUNT(glpi_tickets.id) as tick, glpi_tickets.status as stat
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0 
AND glpi_tickets.status NOT IN ".$status."  
".$entidade."
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")      
GROUP BY glpi_tickets.status
ORDER BY stat  ASC ";

		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2)){ 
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

	window.dashboardChart('pie1', {
		title: {
			text: ''
		},
		tooltip: {
			trigger: 'item',
			formatter: function (p) {
				return p.seriesName + ': <b>' + p.value + ' - ( ' + p.percent.toFixed(1) + '% )</b>';
			}
		},
		series: [{
			type: 'pie',
			name: '".__('Tickets','dashboard')."',
			radius: ['25%', '47.5%'],
			center: ['50%', '45%'],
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
