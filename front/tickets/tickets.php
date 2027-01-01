<?php

include "../inc/functions.php";
require_once __DIR__ . '/../inc/query_helpers.php';
global $DB, $CFG_GLPI;

Session::checkLoginUser();
Session::checkRight("profile", READ);
?>

<html> 
	<head>
		<title> GLPI - <?php echo __('Open Tickets','dashboard'); ?> </title>
		<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7" />
		<meta http-equiv="content-language" content="en-us" />
		<meta http-equiv="refresh" content= "45"/>
		
		<link rel="icon" href="../img/dash.ico" type="image/x-icon" />
		<link rel="shortcut icon" href="../img/dash.ico" type="image/x-icon" />
		<link href="../css/styles.css" rel="stylesheet" type="text/css" />
		<link href="../css/bootstrap.css" rel="stylesheet" type="text/css" />
		<link href="../css/bootstrap-responsive.css" rel="stylesheet" type="text/css" />
		
		<script src="../js/jquery.min.js" type="text/javascript" ></script>
		<script src="../js/jquery.jclock.js"></script>
		
		<script src="../js/media/js/jquery.dataTables.min.js"></script>
		<link href="../js/media/css/dataTables.bootstrap.css" type="text/css" rel="stylesheet" />  
		<script src="../js/media/js/dataTables.bootstrap.js"></script> 
		
		<script type="text/javascript">
			$(function($) {
				var options = {
				timeNotation: '24h',
				am_pm: true,
				fontSize: '38px'
			}
				$('#clock').jclock(options);
			});
			
		</script>
		
		<style>
			table.dataTable thead .sorting::after { content: "" !important; }
			
			.sorting {
		   	color: #fff;
		    	background-color: #555 !important;
		 	}
		 	.sorting > a { color: #fff !important;}
		    
		</style>
		
		<?php echo '<link rel="stylesheet" type="text/css" href="../css/style-'.dashboard_allowed_theme($_SESSION['style'] ?? '').'">'; ?>
		<style>.titulo_cham { text-shadow: none !important; }</style>
		
		<?php
		$sql_s = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'status' AND users_id = ".$_SESSION['glpiID']."";
		$result_s = $DB->doQuery($sql_s);
		$res_status = $DB->result($result_s,0,'value');
		
		if($res_status != '') {
			$status = "(".$res_status.")";
			$status1 = "AND glpi_tickets.status IN ".$status."";
			
		}
		else {
			$status = "('5','6')";
			$status1 = "AND glpi_tickets.status NOT IN ".$status."";
		}		
		
		// entity
		$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
		$result_e = $DB->doQuery($sql_e);
		$sel_ent = $DB->result($result_e,0,'value');

		if($sel_ent == '' || $sel_ent == -1) {
			//get user entities
			$entities = Profile_User::getUserEntitiesForRight($_SESSION['glpiID'], Ticket::$rightname, Ticket::READALL);
			$entities = array_values(array_unique(array_map('intval', $entities)));
			if (!$entities) {
				http_response_code(403);
				echo '<div class="alert alert-danger" role="alert">' . htmlescape(__('No accessible entities found for tickets.')) . '</div>';
				exit;
			}
			$ent = implode(",",$entities);
			$entidade = "AND glpi_tickets.entities_id IN (".$ent.")";
			$ent_problem = "AND glpi_problems.entities_id IN (".$ent.")";
		}

		else {
			// Validate and filter entities from user config
			$sel_ent_array = array_map('intval', explode(',', $sel_ent));
			$user_entities = Profile_User::getUserEntitiesForRight($_SESSION['glpiID'], Ticket::$rightname, Ticket::READALL);
			$user_entities = array_map('intval', $user_entities);
			$valid_entities = array_intersect($sel_ent_array, $user_entities);

			if (empty($valid_entities)) {
				http_response_code(403);
				echo '<div class="alert alert-danger" role="alert">' . htmlescape(__('No accessible entities found for tickets.')) . '</div>';
				exit;
			}

			$ent = implode(",", $valid_entities);
			$entidade = "AND glpi_tickets.entities_id IN (".$ent.")";
			$ent_problem =  "AND glpi_problems.entities_id IN (".$ent.")";
		}
		
		//var_dump($entities);

		// contar chamados abertos
		$sql = "SELECT COUNT(glpi_tickets.id) AS total
		FROM glpi_tickets
		WHERE glpi_tickets.is_deleted = 0
		".$status1."
		AND glpi_tickets.entities_id IN (".$ent.")" ;


		$result = $DB->doQuery($sql);
		$data = $DB->fetchAssoc($result);

		$abertos = $data['total'];

		?>
	</head>
<?php
echo '<body>';

//contar chamados de hoje - today tickets
$datahoje = date("Y-m-d");

$sql = "
SELECT COUNT( * ) AS total
FROM glpi_tickets
WHERE glpi_tickets.is_deleted =0
".dashboard_day_between("glpi_tickets.date", $datahoje)."
AND glpi_tickets.entities_id IN (".$ent.")" ;

$result = $DB->doQuery($sql);
$hoje = $DB->fetchAssoc($result);


// chamados de ontem - yesterday tickets
$dataontem = date('Y-m-d', strtotime('-1 day'));

$sql = "
SELECT COUNT( * ) AS total
FROM glpi_tickets
WHERE glpi_tickets.is_deleted =0
".dashboard_day_between("glpi_tickets.date", $dataontem)."
AND glpi_tickets.entities_id IN (".$ent.")" ;

$result = $DB->doQuery($sql);
$ontem = $DB->fetchAssoc($result);


//$cham_ontem = "'Chamados de ontem: " . $ontem['total'] . "'";
if ($ontem['total'] > $hoje['total']) { $up_down = "../img/down.png"; }
if ($ontem['total'] < $hoje['total']) { $up_down = "../img/up.png"; }
if ($ontem['total'] == $hoje['total']) { $up_down = "../img/blank.gif"; }

//entity name
$query_name = "
SELECT name, completename AS cname 
FROM glpi_entities
WHERE glpi_entities.id IN (".$ent.")" ;

$result_n = $DB->doQuery($query_name);
$ent_name = $DB->result($result_n, 0, 'cname');

?>

<div id="clock" style="align:right; position:absolute; margin-top:5px;"></div>

<div id='content'>
	<div id='container-fluid' > 
		<div id="head-cham" class="row-fluid">	
				<table class="col-md-12 col-sm-12" style="margin-left:auto; margin-right:auto;" border="0">
					<tr><td>&nbsp;</td></tr>
					<tr>
						<td align="center"><span class="titulo_cham"><?php echo __('Open Tickets','dashboard'); ?>:</span> <span class="total"> <?php echo " ".$abertos ; ?> </span> 
							<span class="titulo_cham" style="font-size:30pt;"><a href="tickets.php" style="font-family: 'RobotoDraft',sans-serif;"> <?php echo " / " . __('Today','dashboard'); ?>: </a> 
								<a href="../../../../front/ticket.php" target="_blank" class="total" style="font-size: 32pt;"> <?php echo " ".$hoje['total'] ; ?> </a>
								<img src= <?php echo $up_down ;?>  class="up_down" alt="" style="margin-top: -10px;" title= <?php echo __('Yesterday','dashboard'). ':';  echo $ontem['total'] ;?>  > </span> 
							</td>
						</tr>					
				</table>
			<p></p>
			</div>	
		<div id="lista_chamados1" class="well info_box row-fluid report" style="">
		
		<?php 				
		
		$order = "ORDER BY glpi_tickets.date_mod DESC";

		if(isset($_REQUEST['order'])) {
		
			$order1 = $_REQUEST['order'];
			
			switch($order1) {
				 case "td": $order = "ORDER BY glpi_tickets.id DESC"; break;
				 case "ta": $order = "ORDER BY glpi_tickets.id ASC"; break;
				 case "sd": $order = "ORDER BY glpi_tickets.status DESC, glpi_tickets.id ASC"; break;
				 case "sa": $order = "ORDER BY glpi_tickets.status ASC, glpi_tickets.id ASC"; break;
				 case "tid": $order = "ORDER BY glpi_tickets.name DESC"; break;
				 case "tia": $order = "ORDER BY glpi_tickets.name ASC"; break;
				 case "ted": $order = "ORDER BY glpi_tickets.id DESC"; break;
				 case "tea": $order = "ORDER BY glpi_tickets.id ASC"; break;
				 case "pd": $order = "ORDER BY glpi_tickets.priority DESC, glpi_tickets.date ASC"; break;
				 case "pa": $order = "ORDER BY glpi_tickets.priority ASC, glpi_tickets.date ASC"; break;	
		  		 case "dd": $order = "ORDER BY glpi_tickets.time_to_resolve DESC"; break;
				 case "da": $order = "ORDER BY glpi_tickets.time_to_resolve ASC"; break;	  	
				}	
			}
			
		else {
				$order = "ORDER BY glpi_tickets.date_mod DESC";
		}
					
				//select tickets				
				$sql_cham = "SELECT DISTINCT glpi_tickets.id, glpi_tickets.name AS descri, glpi_tickets.status AS status, glpi_tickets.date_mod, 
				glpi_tickets.date AS initdate, glpi_tickets.priority, glpi_tickets.time_to_resolve AS duedate, glpi_tickets.locations_id AS lid, glpi_tickets.entities_id AS entity
				FROM glpi_tickets_users, glpi_tickets, glpi_users
				WHERE glpi_tickets.is_deleted = 0
				".$status1."
				AND glpi_tickets.id = glpi_tickets_users.`tickets_id`
				AND glpi_tickets_users.`users_id` = glpi_users.id				
				AND glpi_tickets.entities_id IN (".$ent.")
				".$order."";
				
				$result_cham = $DB->doQuery($sql_cham);
				
				//check time_to_resolve	
				$sql_due = "SELECT COUNT(glpi_tickets.id) AS count_due
				FROM glpi_tickets
				WHERE  glpi_tickets.status NOT IN (4,5,6) 
				AND glpi_tickets.is_deleted = 0
				AND glpi_tickets.time_to_resolve IS NOT NULL
				AND glpi_tickets.entities_id IN (".$ent.")" ;
						
				$result_due = $DB->doQuery($sql_due);				
				$count_due = $DB->result($result_due,0,'count_due');
					
				//Show due date or location or entity	
				$query_due = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'duedate' AND users_id = ".$_SESSION['glpiID']." ";																
				$result_due = $DB->doQuery($query_due);
				
				$show_due = $DB->result($result_due,0,'value');	
				
				$query_loc = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'location' AND users_id = ".$_SESSION['glpiID']." ";																
				$result_loc = $DB->doQuery($query_loc);
				
				$show_loc = $DB->result($result_loc,0,'value');
				
				$query_ent = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity_cham' AND users_id = ".$_SESSION['glpiID']." ";																
				$result_ent = $DB->doQuery($query_ent);
				
				$show_ent = $DB->result($result_ent,0,'value');
				
				$query_tit = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'title' AND users_id = ".$_SESSION['glpiID']." ";																
				$result_tit = $DB->doQuery($query_tit);
				
				$show_tit = $DB->result($result_tit,0,'value');
				
				$th_due = '';
				if($show_due != 0) {
					if($count_due > 0) {
$th_due = "";
						$th_due = "<th style='text-align:center; color:#fff;'><a href='tickets.php?order=da'>&nbsp<font size=2.5pt; font-family='webdings'style='color:#fff;'>&#x25BE;&nbsp;</font></a>". __('Due Date','dashboard')."<a href='tickets.php?order=dd'><font size=2.5pt; font-family='webdings'style='color:#fff;'>&nbsp;&#x25B4;</font></a></th>";
					}
					else {$th_due = '' ;}			
				}					
					
				echo "<table id='tickets' class='display' style='font-size: 20px; font-weight:bold;' cellpadding = 2px >				
				<thead>
					<tr class='up-down'>
						<th style='text-align:center;'><a href='tickets.php?&order=ta'>&nbsp<font size=2.5pt; font-family='webdings' style='color:#fff;'style='color:#fff;'>&#x25BE;&nbsp;</font></a>". __('ID','dashboard')."<a href='tickets.php?&order=td'><font size=2.5pt; font-family='webdings'style='color:#fff;'>&nbsp;&#x25B4;</font></a></th>
						<th style='text-align:center;'><a href='tickets.php?&order=sa'><font size=2.5pt; font-family='webdings'style='color:#fff;'>&#x25BE;&nbsp;</font></a>". __('Status')."<a href='tickets.php?&order=sd'><font size=2.5pt; font-family='webdings'style='color:#fff;'>&nbsp;&#x25B4;</font></a></th>";

				if($show_tit != 0 || $show_tit == '') {	
					echo	"<th style='text-align:center;'>". __('Title')."</th>";
					}
						
				echo "<th style='text-align:center;'>". __('Technician')."</th>
						<th style='text-align:center;'>". __('Requester')."</th>";

				if($show_ent == 1) {	
					echo	"<th style='text-align:center;'>". __('Entity')."</th>";
					}
					
				if($show_loc == 1) {	
					echo	"<th style='text-align:center;'>". __('Location')."</th>";
					}	
					
				echo $th_due."									
						<th style='text-align:center;'><a href='tickets.php?&order=pa'>&nbsp<font size=2.5pt; font-family='webdings'style='color:#fff;'>&#x25BE;&nbsp;</font></a>". __('Priority')."<a href='tickets.php?&order=pd'><font size=2.5pt; font-family='webdings'style='color:#fff;'>&nbsp;&#x25B4;</font></a></th>
					</tr>
				</thead>
				<tbody>";
			
		
				// Batch-load per-ticket related data once instead of 5 queries per row (N+1).
				$rows_all = array();
				while ($row_buf = $DB->fetchAssoc($result_cham)) {
					$rows_all[] = $row_buf;
				}

				$t_ids = array(); $l_ids = array(); $e_ids = array();
				foreach ($rows_all as $row_buf) {
					$t_ids[(int) $row_buf['id']] = (int) $row_buf['id'];
					if ((int) $row_buf['lid'] > 0) { $l_ids[(int) $row_buf['lid']] = (int) $row_buf['lid']; }
					if ((int) $row_buf['entity'] > 0) { $e_ids[(int) $row_buf['entity']] = (int) $row_buf['entity']; }
				}
				$t_list = !empty($t_ids) ? implode(',', $t_ids) : '0';
				$l_list = !empty($l_ids) ? implode(',', $l_ids) : '0';
				$e_list = !empty($e_ids) ? implode(',', $e_ids) : '0';

				// technician (type=2) + requester (type=1)
				$user_map = array();
				$sql_users = "SELECT glpi_tickets_users.tickets_id AS tid, glpi_tickets_users.type AS utype, glpi_users.firstname AS name, glpi_users.realname AS sname
					FROM glpi_tickets_users, glpi_users
					WHERE glpi_tickets_users.tickets_id IN (" . $t_list . ")
					AND glpi_tickets_users.users_id = glpi_users.id
					AND glpi_tickets_users.type IN (1, 2)";
				$result_users = $DB->doQuery($sql_users);
				while ($row_u = $DB->fetchAssoc($result_users)) {
					$tid = (int) $row_u['tid'];
					$utype = (int) $row_u['utype'];
					if (!isset($user_map[$tid])) {
						$user_map[$tid] = array(1 => null, 2 => null);
					}
					if ($user_map[$tid][$utype] === null) {
						$user_map[$tid][$utype] = $row_u;
					}
				}

				// priority configs (only a handful exist) keyed by priority number
				$prio_cfg = array();
				$result_prio_all = $DB->doQuery("SELECT name, value FROM glpi_configs WHERE name LIKE 'priority_%'");
				while ($row_pc = $DB->fetchAssoc($result_prio_all)) {
					if (preg_match('/^priority_(\d+)$/', $row_pc['name'], $m)) {
						$prio_cfg[(int) $m[1]] = $row_pc;
					}
				}

				// locations
				$loc_map = array();
				$result_loc_all = $DB->doQuery("SELECT id, name FROM glpi_locations WHERE id IN (" . $l_list . ")");
				while ($row_l = $DB->fetchAssoc($result_loc_all)) {
					$loc_map[(int) $row_l['id']] = $row_l['name'];
				}

				// entities
				$ent_map = array();
				$result_ent_all = $DB->doQuery("SELECT id, completename AS cname FROM glpi_entities WHERE id IN (" . $e_list . ")");
				while ($row_e = $DB->fetchAssoc($result_ent_all)) {
					$ent_map[(int) $row_e['id']] = $row_e['cname'];
				}

				foreach($rows_all as $row){

					$status1 = $row['status'];
					
					if($status1 == "1" ) { $status1 = "new";} 
					if($status1 == "2" ) { $status1 = "assign";} 
					if($status1 == "3" ) { $status1 = "plan";} 
					if($status1 == "4" ) { $status1 = "waiting";} 
					if($status1 == "5" ) { $status1 = "solved";}  	            
					if($status1 == "6" ) { $status1 = "closed";}
					if($status1 == "13" ) { $status1 = "feedback";}
					if($status1 == "14" ) { $status1 = "waiting_list";}
					if($status1 == "15" ) { $status1 = "in_attendance";}
					
					//get technician + requester (batched above)
					$tid = (int) $row['id'];
					$row_tec = isset($user_map[$tid][2]) ? $user_map[$tid][2] : array('name' => '', 'sname' => '');
					$row_req = isset($user_map[$tid][1]) ? $user_map[$tid][1] : array('name' => '', 'sname' => '');

					//get priority (batched config map above)
					$pnum = (int) $row['priority'];
					$row_prio = isset($prio_cfg[$pnum]) ? $prio_cfg[$pnum] : array('name' => 'priority_' . $pnum, 'value' => '');
					
					$prio_color = (isset($row_prio['value']) && preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $row_prio['value'])) ? $row_prio['value'] : '';
					$priority = substr($row_prio['name'],9,10);
					
					if($priority == 1) {
						$prio_name = _x('priority', 'Very low'); }
					
					if($priority == 2) {
						$prio_name = _x('priority', 'Low'); }
						
					if($priority == 3) {
						$prio_name = _x('priority', 'Medium'); } 		
						
					if($priority == 4) {	
						$prio_name = _x('priority', 'High'); }
						
					if($priority == 5) {
						$prio_name = _x('priority', 'Very high'); } 	
						
					if($priority == 6) {
						$prio_name = _x('priority', 'Major'); } 			 				 					 	
			
					//get Location (batched above)
					$row_loc = array('name' => isset($loc_map[(int) $row['lid']]) ? $loc_map[(int) $row['lid']] : '');

					//get entity (batched above)
					$row_ent = array('cname' => isset($ent_map[(int) $row['entity']]) ? $ent_map[(int) $row['entity']] : '');
			
					echo "
					<tr class='title' style='font-weight:normal;'>
						<td style='text-align:center; vertical-align:middle; font-weight:bold;'> <a href=../../../../front/ticket.form.php?id=". $row['id'] ." target=_blank > <span >" . $row['id'] . "</span> </a></td>
						<td style='vertical-align:middle;'><span><img src=../../../../pics/".$status1.".png /> ".Ticket::getStatus($row['status'])."</span ></td>";
					
					if($show_tit != 0 || $show_tit == '') {	
						echo "<td style='vertical-align:middle;'><a href=../../../../front/ticket.form.php?id=". $row['id'] ." target=_blank > <span>" . htmlescape($row['descri']) . "</span> </a></td>";
					}
					
					if(isset($row_tec['name'])) {		
					echo "<td style='vertical-align:middle;'><span >". htmlescape($row_tec['name']) ." ".htmlescape($row_tec['sname']) ."</span> </td>";
					} else {
						echo "<td style='vertical-align:middle;'><span ></span> </td>";
					}
			
					echo "<td style='vertical-align:middle;'><span >". htmlescape($row_req['name']) ." ".htmlescape($row_req['sname']) ."</span> </td>";
								
					if($show_ent == 1) {
						echo "<td style='vertical-align:middle; text-align:left; font-size:14pt;'>" . htmlescape($row_ent['cname']) . "</td>";
					}
						
					if($show_loc == 1) {
						echo "<td style='vertical-align:middle; text-align:center; font-size:14pt;'>" . htmlescape($row_loc['name']) . "</td>";
					}
					
				if($show_due != 0) {
					if($count_due > 0) {
						if($row['duedate'] != '') {
							$now = date("Y-m-d H:i");
											
								//porcentagem
								$time_total = strtotime($row['duedate']) - strtotime($row['initdate']);
								$time_pass = strtotime($row['duedate']) - strtotime($now);
								$perc = round(($time_pass*100)/$time_total,1);
								$barra = round(100 - $perc,1);
						
								// cor barra
								if($barra == 100) { $cor = "progress-bar-danger"; }
								if($barra > 95 and $barra < 100) { $cor = "progress-bar-danger"; }
								if($barra > 70 and $barra < 95) { $cor = "progress-bar-warning"; }
								if($barra > 50 and $barra <= 70) { $cor = "progress-bar-default"; }
								if($barra > 0 and $barra <= 50) { $cor = "progress-bar-success"; }
								if($barra < 0) { $cor = ""; $barra = 0; }
								
								if($row['duedate'] < $now ) {
									echo "<td style='text-align:center; vertical-align:middle; font-size:14pt; color:red;'><span>". conv_data_hora($row['duedate']) ."</span> 
											<div class='progress' style='margin-top: 9px;'>
												<div class='progress-bar progress-bar-danger' role='progressbar' aria-valuenow='100' aria-valuemin='0' aria-valuemax='100' style='width: 100%;'>
									    			<span style='font-weight:bold; color:#FFF;'> 100% </span>
									    		</div>
												</div>								
											</td>";
								}
								else {
									echo "<td style='text-align:center; vertical-align:middle; font-size:14pt; color:green;'><span>". conv_data_hora($row['duedate']) ."</span>";
										if($barra != 0) { 
										echo " 
												<div class='progress' style='margin-top: 9px;'>
													<div class='progress-bar ". $cor ."' role='progressbar' aria-valuenow='".$barra."' aria-valuemin='0' aria-valuemax='100' style='width: ".$barra."%;'>
										    			<span style='font-weight:bold; color:#FFF;'>".$barra."% </span>
										    		</div>
													</div>								
												</td>";
										}
										else { echo "</td>";}
								}
						}
					}
				}
						
					echo "								
						<td style='vertical-align:middle; text-align:center; background-color:". $prio_color .";'>" . $prio_name . "</td>
					</tr>"; 		 
				 } 
		 		 
				echo "</tbody>
						</table>"; ?>
			
			</div>
		</div>
</div>

<style type="text/css">
table.dataTable thead > tr > th {
    padding-right: 10px;
}
</style>


<script type="text/javascript" charset="utf-8">

$('#tickets')
	.removeClass( 'display' )
	.addClass('table table-striped table-bordered table-hover');


$(document).ready(function() {	
   
    $('#tickets').dataTable({
        "bJQueryUI": false,
        //"sPaginationType": "full_numbers",
        "bFilter": false,         
         sorting: false,
        "bLengthChange": false,
        "bPaginate": false, 
        "scrollY":        "75vh",
        "scrollCollapse": true,
        //"iDisplayLength": 15,
    	  //"aLengthMenu": [[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],     	    	  
    	   
        "sDom": 'T<"clear">lfrtip', 

        //"bSortCellsTop": false,
        "sAlign": "right"    	      	      	  		  
    });    
} );

</script>

</body>
</html>
