
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/query_helpers.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$query_unk = "SELECT count(*) AS total
FROM `glpi_networkequipments`
WHERE `is_deleted` = 0
AND `networkequipmentmodels_id` = 0
".$ent_net." ";

$result = $DB->doQuery($query_unk);
$unk = $DB->result($result,0,'total');


$query_os = "
SELECT glpi_networkequipmentmodels.name AS name, count( glpi_networkequipments.id ) AS conta
FROM glpi_networkequipmentmodels, glpi_networkequipments
WHERE glpi_networkequipments.is_deleted =0
AND glpi_networkequipmentmodels.id = glpi_networkequipments.networkequipmentmodels_id
".$ent_net."
GROUP BY glpi_networkequipmentmodels.name
ORDER BY count( glpi_networkequipments.id ) DESC ";

		
$result_os = $DB->doQuery($query_os);

$arr_grf_os = array();

if($unk != 0) {
$arr_grf_os[__('Unknow','dashboard')] = $unk;
}

while ($row_result = $DB->fetchAssoc($result_os))		
{ 
	$v_row_result = $row_result['name'];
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

	window.dashboardChart('graf_net2', {
		title: {
			text: " . dashboard_js_string(__('Networkequipments by Model','dashboard')) . "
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
