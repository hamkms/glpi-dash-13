
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$query_unk = "SELECT count(*) AS total
FROM glpi_phones
WHERE is_deleted = 0
AND manufacturers_id = 0
AND is_template = 0 
".$ent_phone." ";

$result = $DB->doQuery($query_unk);
$unk = $DB->result($result,0,'total');


$query_os = "
SELECT glpi_manufacturers.name AS name, count( glpi_phones.id ) AS conta
FROM glpi_manufacturers, glpi_phones
WHERE glpi_phones.is_deleted =0
AND glpi_manufacturers.id = glpi_phones.manufacturers_id
AND is_template = 0 
".$ent_phone." 
GROUP BY glpi_manufacturers.name
ORDER BY count( glpi_phones.id ) DESC ";

		
$result_os = $DB->doQuery($query_os);

$arr_grf_os = array();

if ((int) $unk > 0) {
	$arr_grf_os[__('Unknown', 'dashboard')] = (int) $unk;
}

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
        $('#graf_phone1').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: '".__('Phones by Manufacturer','dashboard')."'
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
