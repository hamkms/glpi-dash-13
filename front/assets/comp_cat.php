
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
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


echo "
<script type='text/javascript'>

$(function () {		
    	   		
		// Build the chart
        $('#graf_cat').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: '".__('Computers by Type','dashboard')."'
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
                    static fn($name, $value) => ['name' => (string) Ticket::getStatus($name), 'y' => (int) $value],
                    $grf2,
                    $quant2
                ), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . "
            }]
        });
    });

		</script>"; 
		?>
