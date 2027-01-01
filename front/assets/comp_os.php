
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/query_helpers.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$query_os = "
SELECT CONCAT(glpi_operatingsystems.name,' ',glpi_operatingsystemversions.name) AS so, count( glpi_computers.id ) AS conta
FROM glpi_operatingsystems, glpi_computers, glpi_items_operatingsystems, glpi_operatingsystemversions
WHERE glpi_computers.is_deleted =0
AND glpi_items_operatingsystems.items_id = glpi_computers.id
AND glpi_operatingsystems.id = glpi_items_operatingsystems.operatingsystems_id
AND glpi_operatingsystemversions.id = glpi_items_operatingsystems.operatingsystemversions_id
".$ent_comp."
GROUP BY CONCAT(glpi_operatingsystems.name,' ',glpi_operatingsystemversions.name)
ORDER BY count( glpi_computers.id ) DESC ";
		
$result_os = $DB->doQuery($query_os);

$arr_grf_os = array();


while ($row_result = $DB->fetchAssoc($result_os))	{ 
	$v_row_result = $row_result['so'];
	$arr_grf_os[$v_row_result] = $row_result['conta'];			
} 
	
$grf_os2 = array_keys($arr_grf_os);
$quant_os2 = array_values($arr_grf_os);

$conta_os = count($arr_grf_os);


$chartData = array();
for($i = 0; $i < $conta_os; $i++) {
	$chartData[] = array(
		'name' => (string) $grf_os2[$i],
		'value' => (int) $quant_os2[$i],
		'selected' => $i === 0
	);
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
echo "
<script type='text/javascript'>

$(function () {

	window.dashboardChart('graf_os', {
		title: {
			text: " . dashboard_js_string(__('Computers by Operating System','dashboard')) . "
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
