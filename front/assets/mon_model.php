
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$query_unk = "SELECT count(*) AS total
FROM `glpi_monitors`
WHERE `is_deleted` = 0
AND `monitormodels_id` = 0
".$ent_mon." ";

$result = $DB->doQuery($query_unk);
$unk = $DB->result($result,0,'total');


$query_os = "
SELECT glpi_monitormodels.name AS name, count( glpi_monitors.id ) AS conta
FROM glpi_monitormodels, glpi_monitors
WHERE glpi_monitors.is_deleted =0
AND glpi_monitormodels.id = glpi_monitors.monitormodels_id
".$ent_mon."
GROUP BY glpi_monitormodels.name
ORDER BY count( glpi_monitors.id ) DESC ";

$result_os = $DB->doQuery($query_os);
$arr_grf_os = array();

if($unk != 0) {
	$arr_grf_os[__('Unknown', 'dashboard')] = $unk;
}

while ($row_result = $DB->fetchAssoc($result_os))	{ 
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
        $('#graf_mon2').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: '".__('Monitors by Model','dashboard')."'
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
                data: [
                    {
                        name: '" . $grf_os2[0] . "',
                        y: $quant_os2[0],
                        sliced: true,
                        selected: true
                    },";
                    
for($i = 1; $i < $conta_os; $i++) {    
     echo '[ "' . $grf_os2[$i] . '", '.$quant_os2[$i].'],';
        }                    
                                                         
echo "                ]
            }]
        });
    });

		</script>"; 
		?>
