<?php
require_once __DIR__ . '/../inc/auth_gate.php';
global $DB;

$assetTables = [
	'Computer' => 'glpi_computers',
	'Monitor' => 'glpi_monitors',
	'Printer' => 'glpi_printers',
	'Networkequipment' => 'glpi_networkequipments',
	'Phone' => 'glpi_phones',
	'Peripheral' => 'glpi_peripherals',
];
$globalEntities = ($sel_ent == '' || $sel_ent == -1)
	? array_map('intval', $_SESSION['glpiactiveentities'])
	: [(int) $sel_ent];
$entityFilter = implode(',', $globalEntities);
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
	$chartData[] = ['name' => __($asset, 'dashboard'), 'y' => $total];
}
$chartDataJson = json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

echo "
<script type='text/javascript'>

$(function () {		
    	   		
		// Build the chart
        $('#graf_global1').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: '".__('Assets by Type','dashboard')."'
            },
            tooltip: {
        	    pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    size: '72.25%',
 					dataLabels: {
								format: '{point.y} - ( {point.percentage:.1f}% )',
                   		style: {
                        	color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                        		},
                        //connectorColor: 'black'
                    },
                showInLegend: true
                }
            },
            series: [{
                type: 'pie',
                name: '',
                data: " . $chartDataJson . "
            }]
        });
    });

		</script>"; 

?>
