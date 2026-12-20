
<?php
require_once __DIR__ . '/../inc/auth_gate.php';
global $DB;
$entityFilter = ($sel_ent == '' || $sel_ent == -1)
	? implode(',', array_map('intval', $_SESSION['glpiactiveentities']))
	: (string) (int) $sel_ent;
$query2 = "
SELECT items.id, items.name, COUNT(consumables.id) AS quantity
FROM glpi_consumableitems AS items
LEFT JOIN glpi_consumables AS consumables ON consumables.consumableitems_id = items.id
WHERE items.entities_id IN (" . $entityFilter . ")
AND items.is_deleted = 0
GROUP BY items.id, items.name
ORDER BY name ASC ";
		
$result2 = $DB->doQuery($query2) or die('erro');
	
echo ' 
<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered table-hover dataTable" id="consumables">
	<thead>
		<tr>
			<th>'. _n('Consumable','Consumables',2).'</th>
			<th>'. __('Quantity','dashboard').'</th>
		</tr>
	</thead>
	<tbody>'; 		

while ($row = $DB->fetchAssoc($result2))	{		
	echo '<tr>
				<td><a href=../../../../front/consumableitem.form.php?id='.(int) $row['id'].'
			 		target="_blank"  style="color:#555555;" >'. htmlspecialchars((string) $row['name'], ENT_QUOTES, 'UTF-8').'</a></td>
				<td>'. (int) $row['quantity'].'</td>
			</tr>';		
}

echo '		
	</tbody>
</table>';

?>

<script type="text/javascript">

$('#consumables')
	.removeClass( 'display' )
	.addClass('table table-striped table-bordered table-hover dataTable');

$(document).ready(function() {
    $('#consumables').DataTable( {    	

		  select: false,	    	    	
        dom: 'Blfrtip',
        filter: false,        
        pagingType: "full_numbers",
        sorting: [[1,'desc'],[0,'desc']],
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
