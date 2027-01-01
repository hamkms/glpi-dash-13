<?php
require_once __DIR__ . '/../inc/auth_gate.php';
require_once __DIR__ . '/../inc/query_helpers.php';
require_once __DIR__ . '/../inc/functions.php';
require_once __DIR__ . '/../inc/assets_entity_filter.php';
global $DB;

$ent_name = ['name' => ''];
$consulta = 0;
$data_ini2 = '';
$data_fin2 = '';
$entityFilter = $assetEntityList;
$query_os = "
SELECT items.id, items.name AS name, items.ref,
       COUNT(cartridges.id) AS conta,
       SUM(CASE WHEN cartridges.date_out IS NOT NULL THEN 1 ELSE 0 END) AS issued
FROM glpi_cartridgeitems AS items
LEFT JOIN glpi_cartridges AS cartridges
    ON cartridges.cartridgeitems_id = items.id
    AND cartridges.entities_id IN (" . $entityFilter . ")
WHERE items.is_deleted = 0
AND items.entities_id IN (" . $entityFilter . ")
GROUP BY items.id, items.name, items.ref
ORDER BY conta DESC ";

$result_os = $DB->doQuery($query_os);

$arr_grf_os = array();

while ($row_result = $DB->fetchAssoc($result_os))	
{ 
	$row_result['name'] ??= '';
	$v_row_result = $row_result['name'];
	$arr_grf_os[$v_row_result] = $row_result['conta'];			
} 
	
$grf_os2 = array_keys($arr_grf_os);
$quant_os2 = array_values($arr_grf_os);

$conta_os = count($arr_grf_os);

echo ' 
<table cellpadding="0" cellspacing="0" border="0" class="display" id="tb_cart">
	<thead>
		<tr>
		<th>'. __('Name').'</th>
		<th>'. __('Reference').'</th>
		<th>'. __('Total').'</th>
		<th>'. __('Used','dashboard').'</th>
		</tr>
	</thead>
	<tbody>'; 		

$DB->dataSeek($result_os,0);
while ($row_result = $DB->fetchAssoc($result_os)) {
	$row_result['name'] ??= '';
	$id = (int) $row_result['id'];
	echo '<tr>
			<td><a href="../../../../front/cartridgeitem.form.php?id=' . $id . '" target="_blank" style="color:#555555;">' . htmlspecialchars((string) $row_result['name'], ENT_QUOTES, 'UTF-8') . '</a></td>
			<td>' . htmlspecialchars((string) $row_result['ref'], ENT_QUOTES, 'UTF-8') . '</td>
			<td>' . (int) $row_result['conta'] . '</td>
			<td>' . (int) $row_result['issued'] . '</td>
			</tr>';
}

echo '		
	</tbody>
</table>';

?>

<script type="text/javascript" >

$('#tb_cart')
	.removeClass( 'display' )
	.addClass('table table-striped table-bordered table-hover dataTable');

$(document).ready(function() {
   $('#tb_cart').DataTable({    	

		  select: true,	    	    	
        dom: 'Blfrtip',
        filter: false,        
        pagingType: "full_numbers",
        sorting: [[1,'desc'],[0,'desc']],
		  displayLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],        
        buttons: [
        	    {
                 extend: "copyHtml5",
                 text: <?php echo dashboard_js_string(__('Copy')); ?>
             },
             {
             	  extend: "collection",
                 text: <?php echo dashboard_js_string(__('Print','dashboard')); ?>,
						  buttons:[ 
						  	{               
		                 extend: "print",
		                 autoPrint: true,
		                 text: <?php echo dashboard_js_string(__('All','dashboard')); ?>,
		                 //message: "<div id='print' class='info_box row-fluid' style='margin-bottom:35px; margin-left: -1px;'><table id='print_tb' class='row-fluid'  style='width: 80%; margin-left: 10%; font-size: 18px; font-weight:bold;' cellpadding = '1px'><td style='font-size: 16px; font-weight:bold; vertical-align:middle;'><span style='color:#000;'> <?php echo __('Location'); ?> : </span><?php echo $ent_name['name']; ?> </td> <td colspan='2' style='font-size: 16px; font-weight:bold; vertical-align:middle;'><span style='color:#000;'> <?php echo  __('Tickets','dashboard'); ?> : </span><?php echo $consulta ; ?></td><td colspan='2' style='font-size: 16px; font-weight:bold; vertical-align:middle; width:200px;'><span style='color:#000;'> <?php echo  __('Period','dashboard'); ?> : </span> <?php echo conv_data($data_ini2); ?> a <?php echo conv_data($data_fin2); ?> </td> </table></div>",		     
		                }, 
							  {               
		                 extend: "print",
		                 autoPrint: true,
		                 text: <?php echo dashboard_js_string(__('Selected','dashboard')); ?>,
		                 //message: "<div id='print' class='info_box row-fluid' style='margin-bottom:35px; margin-left: -1px;'><table id='print_tb' class='row-fluid'  style='width: 80%; margin-left: 10%; font-size: 18px; font-weight:bold;' cellpadding = '1px'><td style='font-size: 16px; font-weight:bold; vertical-align:middle;'><span style='color:#000;'> <?php echo __('Location'); ?> : </span><?php echo $ent_name['name']; ?> </td> <td colspan='2' style='font-size: 16px; font-weight:bold; vertical-align:middle;'><span style='color:#000;'> <?php echo  __('Tickets','dashboard'); ?> : </span><?php echo $consulta ; ?></td><td colspan='2' style='font-size: 16px; font-weight:bold; vertical-align:middle; width:200px;'><span style='color:#000;'> <?php echo  __('Period','dashboard'); ?> : </span> <?php echo conv_data($data_ini2); ?> a <?php echo conv_data($data_fin2); ?> </td> </table></div>",
		                 exportOptions: {
		                    modifier: {
		                        selected: true
		                    }
		                }
		                }
	                ]
             }

        ]
        
    } );
} );
		
</script>  
