<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$query_os = "
SELECT glpi_softwares.name AS name, COUNT(DISTINCT installed_versions.items_id) AS conta
FROM glpi_softwares
LEFT JOIN glpi_softwareversions ON glpi_softwareversions.softwares_id = glpi_softwares.id
LEFT JOIN glpi_items_softwareversions AS installed_versions
    ON installed_versions.softwareversions_id = glpi_softwareversions.id
    AND installed_versions.itemtype = 'Computer'
    AND installed_versions.is_deleted = 0
    AND installed_versions.is_deleted_item = 0
".$ent_soft."
GROUP BY glpi_softwares.id, glpi_softwares.name
ORDER BY conta DESC
LIMIT 10 ";

		
$result_os = $DB->doQuery($query_os);

$arr_grf_os = array();


while ($row_result = $DB->fetchAssoc($result_os))		
	{ 
	$v_row_result = $row_result['name'];
	$arr_grf_os[$v_row_result] = $row_result['conta'];			
	} 
	
$grf_os2 = array_keys($arr_grf_os);
$quant_os2 = array_values($arr_grf_os);

$conta_os = count($arr_grf_os);


echo "
<script type='text/javascript'>

$(function () {		
    	   		
		// Build the chart
        $('#graf_soft2').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: '".__('Top 10 - Software Install','dashboard')."'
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
                data: " . json_encode(array_map(
                    static fn($name, $value) => ['name' => (string) $name, 'y' => (int) $value],
                    $grf_os2,
                    $quant_os2
                ), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . "
            }]
        });
    });

		</script>"; 
		?>
