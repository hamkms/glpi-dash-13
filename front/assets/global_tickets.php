<?php
require_once __DIR__ . '/../inc/auth_gate.php';
global $DB;

$globalTicketEntities = ($sel_ent == '' || $sel_ent == -1)
	? array_map('intval', $_SESSION['glpiactiveentities'])
	: [(int) $sel_ent];
$globalTicketEntityFilter = 'AND glpi_tickets.entities_id IN (' . implode(',', $globalTicketEntities) . ')';

$query_os = "
SELECT glpi_items_tickets.itemtype AS tipo, glpi_items_tickets.`items_id` AS id , COUNT(*) AS conta
FROM glpi_items_tickets
INNER JOIN glpi_tickets ON glpi_items_tickets.tickets_id = glpi_tickets.id
WHERE glpi_items_tickets.`itemtype` <> ''
AND glpi_items_tickets.`items_id` > 0
AND glpi_items_tickets.`itemtype` <> 'PluginProjetProjet'
AND glpi_tickets.is_deleted = 0
" . $globalTicketEntityFilter . "
GROUP BY glpi_items_tickets.`itemtype` , glpi_items_tickets.`items_id`
ORDER BY conta DESC
LIMIT 100  ";

$result_os = $DB->doQuery($query_os) or die('erro_global');


$arr_grf_os = array();
$itemNames = [];

$ticketItems = [];

while ($row_result = $DB->fetchAssoc($result_os))	
	{ 
	$v_row_result = $row_result['tipo'];
	$arr_grf_os[$v_row_result] = $row_result['conta'];			
	$ticketItems[$row_result['tipo']][] = (int) $row_result['id'];
	} 

foreach ($ticketItems as $itemType => $itemIds) {
	$itemClass = getItemForItemtype($itemType);
	if (!$itemClass || !is_a($itemClass, CommonDBTM::class, true)) {
		continue;
	}
	$table = $itemClass::getTable();
	if (!preg_match('/^glpi_[a-z0-9_]+$/', $table)) {
		continue;
	}
	foreach (array_chunk($itemIds, 500) as $chunk) {
		$namesQuery = 'SELECT id, name FROM `' . $table . '` WHERE id IN (' . implode(',', $chunk) . ')';
		$namesResult = $DB->doQuery($namesQuery);
		while ($namesResult && ($nameRow = $DB->fetchAssoc($namesResult))) {
			$itemNames[$itemType][(int) $nameRow['id']] = $nameRow['name'];
		}
	}
}
	
$grf_os2 = array_keys($arr_grf_os);
$quant_os2 = array_values($arr_grf_os);

$conta_os = count($arr_grf_os);


echo ' 
<table cellpadding="0" cellspacing="0" border="0" class="display" id="a_tickets">
	<thead>
		<tr>
		<th>'. __('Assets').'</th>
		<th>'. __('Type').'</th>
		<th>'. __('Tickets').'</th>
		</tr>
	</thead>
	<tbody>'; 		

$DB->dataSeek($result_os, 0);
while ($row_result = $DB->fetchAssoc($result_os)) {
	$tipo = strtolower($row_result['tipo']);
	$id = (int) $row_result['id'];
	$name = $itemNames[$row_result['tipo']][$id] ?? null;
	if ($name !== null) {
	echo '<tr>
			<td><a href=../../../../front/'.$tipo.'.form.php?id='.$id.' target="_blank"  style="color:#555555;" >'. htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8').'</a></td>
			<td>'. __($row_result['tipo']).'</td>
			<td>'. (int) $row_result['conta'].'</td>
			</tr>';		
}

}

echo '		
	</tbody>
</table>';
?>

<script type="text/javascript" >
$('#a_tickets')
	.removeClass( 'display' )
	.addClass('table table-striped table-bordered table-hover dataTable');

$(document).ready(function() {
   $('#a_tickets').DataTable({    	

		  select: false,	    	    	
        dom: 'Blfrtip',
        filter: false,        
        pagingType: "full_numbers",
        sorting: [[2,'desc'],[1,'desc']],
		  displayLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],        
        buttons: [
        	    {
                 extend: "copyHtml5",
                 text: "<?php echo __('Copy'); ?>"
             },
             {
             	  extend: "collection",
                 text: "<?php echo __('Print','dashboard'); ?>",
						  buttons:[ 
						  	{               
		                 extend: "print",
		                 autoPrint: true,
		                 text: "<?php echo __('All','dashboard'); ?>",
		                 		     
		                }, 
							  {               
		                 extend: "print",
		                 autoPrint: true,
		                 text: "<?php echo __('Selected','dashboard'); ?>",		                 
		                 exportOptions: {
		                    modifier: {
		                        selected: true
		                    }
		                }
		                }
	                ]
             },
             {
                 extend: "collection",
                 text: "<?php echo _x('button', 'Export'); ?>",
                 buttons: [ "csvHtml5", "excelHtml5",
                  {
                 		extend: "pdfHtml5",
                 		orientation: "landscape",
                 		message: "",
                 		
                  } 
                  ]
             }
        ]
        
    } );
} );
		
</script>  
