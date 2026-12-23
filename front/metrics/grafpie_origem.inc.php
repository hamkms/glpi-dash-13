<?php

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
			trigger: 'item',
			formatter: function (p) {
				return p.seriesName + ': <b>' + p.value + ' - ( ' + p.percent.toFixed(1) + '% )</b>';
			}
		},
		legend: {
			bottom: 0,
			left: 'center',
			textStyle: {
				color: '#A0A0A0',
				fontSize: 12
			}
		},
		series: [{
			type: 'pie',
			name: '".__('Tickets','dashboard')."',
			radius: '32.5%',
			center: ['50%', '50%'],
			selectedMode: 'single',
			label: {
				position: 'inside',
				color: '#000',
				fontWeight: 'bold',
				formatter: function (p) {
					return p.percent ? Math.round(p.percent) + '%' : '';
				}
			},
			data: " . $chartDataJson . "
		}]
	}, { height: 250 });
});

</script>"; 
		?>
