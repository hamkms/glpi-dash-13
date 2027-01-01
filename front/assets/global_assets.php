<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/query_helpers.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$assetTables = [
	'Computer' => 'glpi_computers',
	'Monitor' => 'glpi_monitors',
	'Printer' => 'glpi_printers',
	'Networkequipment' => 'glpi_networkequipments',
	'Phone' => 'glpi_phones',
	'Peripheral' => 'glpi_peripherals',
];
$entityFilter = $assetEntityList;
$arr_totals = [];

foreach ($assetTables as $asset => $table) {
	$query = "SELECT COUNT(id) AS total
		FROM {$table}
		WHERE is_deleted = 0
		AND is_template = 0
		AND entities_id IN ({$entityFilter})";
	$result = $DB->doQuery($query);
	$arr_totals[$asset] = (int) $DB->result($result, 0, 'total');
}

$chartData = [];
foreach ($arr_totals as $asset => $total) {
	$chartData[] = ['name' => __($asset, 'dashboard'), 'value' => (int) $total];
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

echo "
<script type='text/javascript'>

$(function () {

	window.dashboardChart('graf_global1', {
		title: {
			text: " . dashboard_js_string(__('Assets by Type','dashboard')) . "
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
