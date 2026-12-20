<?php
require_once __DIR__ . '/../inc/auth_gate.php';
global $DB;

$query2 = "
SELECT
    glpi_phones.id,
    glpi_phones.name,
    glpi_phones.users_id,
    states.name AS state_name,
    manufacturers.name AS manufacturer_name,
    phone_types.name AS phone_type_name,
    phone_models.name AS phone_model_name,
    (
        SELECT GROUP_CONCAT(DISTINCT asset_groups.completename ORDER BY asset_groups.completename SEPARATOR ', ')
        FROM glpi_groups_items AS group_items
        INNER JOIN glpi_groups AS asset_groups ON asset_groups.id = group_items.groups_id
        WHERE group_items.items_id = glpi_phones.id
        AND group_items.itemtype = 'Phone'
        AND group_items.type = " . Group_Item::GROUP_TYPE_TECH . "
    ) AS group_name
FROM glpi_phones
LEFT JOIN glpi_states AS states ON states.id = glpi_phones.states_id
LEFT JOIN glpi_manufacturers AS manufacturers ON manufacturers.id = glpi_phones.manufacturers_id
LEFT JOIN glpi_phonetypes AS phone_types ON phone_types.id = glpi_phones.phonetypes_id
LEFT JOIN glpi_phonemodels AS phone_models ON phone_models.id = glpi_phones.phonemodels_id
WHERE glpi_phones.is_deleted = 0
AND glpi_phones.is_template = 0
" . $ent_phone . "
ORDER BY glpi_phones.id ASC ";
	
$result2 = $DB->doQuery($query2) or die('erro');
	
echo ' 
<table cellpadding="0" cellspacing="0" border="0" class="display" id="phone_report">
	<thead>
		<tr>
		<th style="color:#555;">'. __('ID').'</th>
		<th style="color:#555;">'. __('Name').'</th>
		<th style="color:#555;">'. __('Status').'</th>
		<th style="color:#555;">'. __('Manufacturer').'</th>
		<th style="color:#555;">'. __('Type').'</th>
		<th style="color:#555;">'. __('Model').'</th>
		<th style="color:#555;">'. __('User').'</th>
		<th style="color:#555;">'. __('Group').'</th>		
		</tr>
	</thead>
	<tbody>'; 		

while ($row = $DB->fetchAssoc($result2))
{
	$name = htmlspecialchars((string) ($row['name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$state = htmlspecialchars((string) ($row['state_name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$manufacturer = htmlspecialchars((string) ($row['manufacturer_name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$type = htmlspecialchars((string) ($row['phone_type_name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$model = htmlspecialchars((string) ($row['phone_model_name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$user = htmlspecialchars((string) getUserName($row['users_id']), ENT_QUOTES, 'UTF-8');
	$group = htmlspecialchars((string) ($row['group_name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$id = (int) $row['id'];

	echo '<tr>
			<td>'. $id .'</td>
			<td><a href="../../../../front/phone.form.php?id='. $id .'" target="_blank" style="color:#555555;">'. $name .'</a></td>
			<td>'. $state .'</td>
			<td>'. $manufacturer .'</td>
			<td>'. $type .'</td>
			<td>'. $model .'</td>
			<td>'. $user .'</td>
			<td>'. $group .'</td>
			</tr>';		
}

echo '		
	</tbody>
</table>';

?>

<script type="text/javascript" >

$('#phone_report')
	.removeClass( 'display' )
	.addClass('table table-striped table-bordered table-hover dataTable');

$(document).ready(function() {
   $('#phone_report').DataTable({    	

		  select: true,	    	    	
        dom: 'Blfrtip',
        filter: false,        
        pagingType: "full_numbers",
        sorting: [[0,'desc'],[1,'desc'],[2,'desc'],[3,'desc'],[4,'desc'],[5,'desc'],[6,'desc'],[7,'desc']],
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
