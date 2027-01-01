
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/query_helpers.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$query2 = "
SELECT glpi_computertypes.name AS so, count( glpi_computers.id ) AS conta
FROM glpi_computertypes, glpi_computers
WHERE glpi_computers.is_deleted =0
AND glpi_computertypes.id = glpi_computers.computertypes_id
".$ent_comp."
GROUP BY glpi_computertypes.name
ORDER BY count( glpi_computers.id ) DESC ";

		
$result2 = $DB->doQuery($query2);

$arr_grf2 = array();
while ($row_result = $DB->fetchAssoc($result2))		
	{ 
	$v_row_result = $row_result['so'];
	$arr_grf2[$v_row_result] = $row_result['conta'];			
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

	window.dashboardChart('graf_cat', {
		title: {
			text: " . dashboard_js_string(__('Computers by Type','dashboard')) . "
		},
		tooltip: {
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
			name: '',
			radius: '36.125%',
			center: ['50%', '55%'],
			selectedMode: 'single',
			label: {
				position: 'outside',
				formatter: function (p) {
					return p.name + ': ' + p.value + ' - ( ' + p.percent.toFixed(1) + '% )';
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
