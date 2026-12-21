<?php

if($id_grp != '') {

	$query2 = "
	SELECT count( glpi_tickets.id ) AS chamados , DATEDIFF( glpi_tickets.solvedate, date ) AS days
	FROM `glpi_groups_tickets`, glpi_tickets, glpi_groups, glpi_requesttypes
	WHERE glpi_groups_tickets.`groups_id` = ".$id_grp."
	AND glpi_groups_tickets.`groups_id` = glpi_groups.id
	AND glpi_groups_tickets.`tickets_id` = glpi_tickets.id
	AND glpi_tickets.is_deleted = 0
	AND glpi_tickets.`requesttypes_id` = glpi_requesttypes.id
	AND glpi_tickets.solvedate IS NOT NULL
	$period
	$entidade
	GROUP BY days ";
}

else {

	$query2 = "
	SELECT count( glpi_tickets.id ) AS chamados , DATEDIFF( glpi_tickets.solvedate, date ) AS days
	FROM glpi_tickets
	WHERE glpi_tickets.solvedate IS NOT NULL
	AND glpi_tickets.is_deleted = 0
	$period
	$entidade
	GROUP BY days ";
}
		
$result2 = $DB->doQuery($query2);


$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2))		
	{ 
		$v_row_result = $row_result['days'];
		$arr_grf2[$v_row_result] = $row_result['chamados'];			
	} 
	
$grf2 = array_keys($arr_grf2);
$quant2 = array_values($arr_grf2);

$conta = count($arr_grf2);


for($i=0; $i < 10; $i++) {

	if(($quant2[$i] ?? 0) != 0) {
		$till[$i] = $quant2[$i];
	}
	else {
		$till[$i] = 0;
	}	
	
	$arr_days[] += $till[$i];

}

$resto = 0;
if ($conta > 10){
	
	for($i=10; $i < $conta; $i++) {

	if(($quant2[$i] ?? 0) != 0) {
			$till[$i] = $quant2[$i];
		}
		else {
			$till[$i] = 0;
		}	
	
		$resto += $till[$i];
	}
}

$timeLabels = array(
	'< 1 ' . __('day','dashboard'),
	'1 - 2 ' . __('days','dashboard'),
	'2 - 3 ' . __('days','dashboard'),
	'3 - 4 ' . __('days','dashboard'),
	'4 - 5 ' . __('days','dashboard'),
	'5 - 6 ' . __('days','dashboard'),
	'6 - 7 ' . __('days','dashboard'),
	'7 - 8 ' . __('days','dashboard'),
	'8 - 9 ' . __('days','dashboard'),
	'9 - 10 ' . __('days','dashboard'),
	'> 10 ' . __('days','dashboard')
);
$timeValues = array($arr_days[0], $arr_days[1], $arr_days[2], $arr_days[3], $arr_days[4], $arr_days[5], $arr_days[6], $till[7], $till[8], $till[9], $resto);
$chartData = array();
for($i = 0; $i < 11; $i++) {
	$val = (int) $timeValues[$i];
	if($val > 0) {
		$chartData[] = array('name' => $timeLabels[$i], 'value' => $val);
	}
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
echo "
<script type='text/javascript'>

$(function () {

	window.dashboardChart('cf-pie-1', {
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
			orient: 'vertical',
			right: 10,
			top: 'middle',
			textStyle: {
				color: '#A0A0A0',
				fontSize: 12
			}
		},
		series: [{
			type: 'pie',
			name: '".__('Tickets','dashboard')."',
			radius: '52.5%',
			center: ['35%', '50%'],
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
	});
});

</script>"; 
		?>
