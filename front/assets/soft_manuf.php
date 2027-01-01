<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/query_helpers.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;
$unk ??= 0;

$query_os = "
SELECT glpi_manufacturers.name AS name, count( glpi_softwares.id ) AS conta
FROM glpi_manufacturers, glpi_softwares
WHERE glpi_softwares.is_deleted = 0
AND glpi_manufacturers.id = glpi_softwares.manufacturers_id
".$ent_soft."
GROUP BY glpi_manufacturers.name
ORDER BY count( glpi_softwares.id ) DESC
LIMIT 10 ";

		
$result_os = $DB->doQuery($query_os);

$arr_grf_os = array();

if($unk != 0) {
$arr_grf_os[__('Unknown','dashboard')] = $unk;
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

	window.dashboardChart('graf_soft1', {
		title: {
			text: " . dashboard_js_string(__('Top 10 - Software Vendors','dashboard')) . "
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
