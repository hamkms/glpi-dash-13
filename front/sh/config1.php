<?php
require_once __DIR__ . '/../inc/sanitize_settings.php';

define('GLPI_ROOT', '../../..');

global $DB;

Session::checkLoginUser();
Session::checkRight("profile", READ);

$can_edit = Session::haveRight(Config::$rightname, UPDATE);
?>        

<html> 
<head>
<meta content="text/html; charset=UTF-8" http-equiv="content-type">
<title> GLPI - <?php echo __('Setup'); ?> </title>
<!-- <base href= "<?php $_SERVER['SERVER_NAME'] ?>" > -->
<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7">
<meta http-equiv="content-language" content="en-us">
<meta charset="utf-8">

<link rel="icon" href="../img/dash.ico" type="image/x-icon" />
<link rel="shortcut icon" href="../img/dash.ico" type="image/x-icon" />
<link href="./css/styles.css" rel="stylesheet" type="text/css">
<link href="./css/bootstrap.css" rel="stylesheet" type="text/css">
<link href="./css/bootstrap-responsive.css" rel="stylesheet" type="text/css">
<link href="./css/font-awesome.css" type="text/css" rel="stylesheet" />

<script src="./js/jquery.js" type="text/javascript"></script>
<script src="./inc/select2/select2.js" type="text/javascript" language="javascript"></script>
<link href="./inc/select2/select2.css" rel="stylesheet" type="text/css">

<?php echo '<link rel="stylesheet" type="text/css" href="./css/style-'.dashboard_allowed_theme($_SESSION['style'] ?? '').'">';  ?> 

<script type="text/javascript">
function reload() {	
	location.href = './config.php';
}

function submitPreset(kind, value) {
	document.getElementById('preset_kind').value = kind;
	document.getElementById('preset_value').value = value;
	document.getElementById('form_preset').submit();
}
</script>

<form id="form_preset" name="form_preset" method="post" action="config1.php" style="display:none;">
	<input type="hidden" name="preset_kind" id="preset_kind" value="">
	<input type="hidden" name="preset_value" id="preset_value" value="">
</form>

</head>

<body style="background-color: #e5e5e5;">

<div id='content' >
<div id='container-fluid' style="margin: 0px 8% 0px 8%;"> 	

	<div id="head-tic" class="row-fluid" >	
		<a href="./index.php"><i class="fa fa-home" style="font-size:14pt; margin-left:25px;"></i><span></span></a>
		<div id="titulo" style="margin-top: 0px; margin-bottom: 25px;"> <a href="config.php" ><?php echo __('Setup')." ".__('Dashboard','dashboard'); ?> </a></div> 
	</div>
			                                                           
<div id="charts" class="row-fluid chart" style="background-color:#fff;">
	<!-- <div id="pad-wrapper" style="background-color:#e5e5e5;"> -->		

		<div id="tabela" class="row-fluid" >		
		<?php
		
		# entity in index
		$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
		$result_e = $DB->doQuery($sql_e);
		$prev_ent = $DB->result($result_e,0,'value');
		
      //echo "<div id='entity' class='center' style='margin-top: 10%; margin-left:-5%'> ";
      echo '<div id="datas-tec2" class="col-md-12 row-fluid" style="background-color:#fff;">';
                        
		function dropdown( $name, array $options, $selected=null )
		{			
		    /*** begin the select ***/
		    $dropdown = '<select name="'.$name.'" id="'.$name.'" style="width: 300px; height: 27px;" onChange="this.form.submit()">'."\n";
		    $selected = $selected;
		    /*** loop over the options ***/
		   // $dropdown .= '<option value="" selected> -- Selecione -- </option>'."\n";
		    foreach( $options as $key=>$option )
		    {
		        /*** assign a selected value ***/
		        $select = $selected==$key ? ' selected' : null;
		        /*** add each option to the dropdown ***/		       
		        $dropdown .= '<option value="'.htmlescape($key).'"'.$select.'>'.htmlescape($option).'</option>'."\n";
		    }
		    /*** close the select ***/
		    $dropdown .= '</select>'."\n";
		    /*** and return the completed dropdown ***/
		    return $dropdown;
		}                        
                        
		// lista de entidades
		$sql_ent = "
		SELECT id, name
		FROM `glpi_entities`
		ORDER BY `name` ASC ";
		
		$result_ent = $DB->doQuery($sql_ent);
		
		$arr_ent = array();
		$arr_ent[0] = "-- ". __('Select a entity', 'dashboard') . " --" ;
	   $arr_ent[-1] = __('All', 'dashboard') ;		
		
		while ($row_result = $DB->fetchAssoc($result_ent))
		    {
		    $v_row_result = $row_result['id'];
		    $arr_ent[$v_row_result] = $row_result['name'] ;
		    }
		
		$name = 'sel_ent';
		$options = $arr_ent;		
		if($prev_ent != "") {
			$selected = $prev_ent;
		}
		else {
			$selected = "0";
	   }			
		            
				      if(isset($_POST['conf']) && $_POST['conf'] == 1 && $can_edit ) {
							if(isset($_POST['sel_ent'])) {
									$ent = (int) $_POST['sel_ent'];

									$query = "INSERT INTO glpi_plugin_dashboard_config (name, value, users_id)
												  VALUES ('entity', '".$ent."', '".$_SESSION['glpiID']."') ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), value = '".$ent."' ";
									$result = $DB->doQuery($query);
									header('Location: config1.php');
									exit;
							}
						}
		                               
 		 
 		echo '<form id="form2" name="form2" class="form1" method="post" action="config.php?conf=1">';  
 						
		echo "<table border='0' style='width: 410px; margin-left: auto; margin-right: auto; margin-bottom: 10px; margin-top:20px;'>
				<tr>
					<td>-- ".__('Entity','dashboard').":&nbsp;";
	
		echo dropdown( $name, $options, $selected );	

		echo "</td>
				</tr>
				</table>";
				Html::closeForm(); 								
		
      echo "<div id='config' class='center' style='margin-top: 0%; margin-left:0%'> ";

		# years in index
		$sql_y = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'num_years' AND users_id = ".$_SESSION['glpiID']."";
		$result_y = $DB->doQuery($sql_y);
		$prev_years = $DB->result($result_y,0,'value');
                        
		//count years
		$query = "SELECT DISTINCT DATE_FORMAT( date, '%Y' ) AS year
			FROM glpi_tickets
			WHERE glpi_tickets.is_deleted = '0'
			AND date IS NOT NULL
			ORDER BY year DESC";
		
		$result = $DB->doQuery($query);
		$conta_y = $DB->numrows($result);
		
		$arr_years = array();
		
		while ($row_y = $DB->fetchAssoc($result))		
			{ 
				$arr_years[] = $row_y['year'];			
			} 
			
		$count_y = count($arr_years);
		            
				      if(isset($_POST['conf']) && $_POST['conf'] == 1 && $can_edit ) {
							if(isset($_POST['num'])) {
									$num = (int) $_POST['num'];
									if ($num < 0 || $num > 100) {
										http_response_code(400);
										echo htmlescape(__('Invalid number of years.'));
										exit;
									}

									$query = "INSERT INTO glpi_plugin_dashboard_config (name, value, users_id)
												  VALUES ('num_years', '".$num."', '".$_SESSION['glpiID']."') ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), value = '".$num."' ";
									$result = $DB->doQuery($query);
									header('Location: config1.php');
									exit;
							}
						}		
						
						// color theme / background / chart colors (preset forms)
							if(isset($_POST['preset_kind'], $_POST['preset_value']) && $can_edit ) {

									$preset_kind = $_POST['preset_kind'];
									$preset_value = $_POST['preset_value'];
									$preset_name = '';
									$preset_stored = '';

									if ($preset_kind == 'theme') {
										$preset_base = preg_replace('/\.css$/', '', $preset_value);
										$allowed_skins = ['default', 'material', 'glpi', 'graphite', 'nature', 'dark', 'trans'];
										if (!in_array($preset_base, $allowed_skins)) {
											http_response_code(400);
											echo htmlescape(__('Invalid theme.'));
											exit;
										}
										$preset_name = 'theme';
										$preset_stored = $preset_base . '.css';
									}
									elseif ($preset_kind == 'back') {
										$allowed_backs = ['back.jpg', 'bg1.jpg', 'bg2.jpg', 'bg3.jpg', 'bg4.jpg', 'bg5.jpg', 'bg6.jpg', 'bg7.jpg', 'bg8.jpg', 'bg9.jpg', 'bg10.jpg', 'bg11.jpg'];
										if (!in_array($preset_value, $allowed_backs)) {
											http_response_code(400);
											echo htmlescape(__('Invalid background.'));
											exit;
										}
										$preset_name = 'back';
										$preset_stored = $preset_value;
									}
									elseif ($preset_kind == 'colors') {
										$preset_base = preg_replace('/\.js$/', '', $preset_value);
										$allowed_colors = ['default', 'dark-unica', 'grid-light', 'grid-night', 'sand-signika', 'gray'];
										if (!in_array($preset_base, $allowed_colors)) {
											http_response_code(400);
											echo htmlescape(__('Invalid chart colors.'));
											exit;
										}
										$preset_name = 'charts_colors';
										$preset_stored = $preset_base . '.js';
									}
									else {
										http_response_code(400);
										echo htmlescape(__('Invalid value.'));
										exit;
									}

									$query = "INSERT INTO glpi_plugin_dashboard_config (name, value, users_id)
											  VALUES ('".$preset_name."', '".$DB->escape($preset_stored)."', '".$_SESSION['glpiID']."') ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), value = '".$DB->escape($preset_stored)."' ";
									$result = $DB->doQuery($query);

									if ($preset_name == 'theme') {
										$_SESSION['theme'] = $preset_stored;
										$_SESSION['style'] = $preset_stored;
									}
									elseif ($preset_name == 'back') {
										$_SESSION['back'] = $preset_stored;
									}
									else {
										$_SESSION['charts_colors'] = $preset_stored;
									}

									header('Location: config1.php');
									exit;

							}
		                               
 		echo '<div id="datas-tecx" class="col-md-12 row-fluid" > 

 				<form id="form1" name="form1" class="form1" method="post" action="config.php?conf=1">';   						
		echo "<table border='0' style='width: 420px; margin-left: auto; margin-right: auto; margin-bottom: 20px; margin-top:20px;'>
				<tr>
					<td>-- ".__('Period in index page','dashboard').":&nbsp; 
						<select id='num' name='num' style='width: 130px;' onChange='this.form.submit()'>
							<option value=''>".__('Select','dashboard')."</option>
							<option value='0'>".__('All')."</option>
							<option value='1'>".__('Current year','dashboard')."</option>";
								
						for($i=2; $i <= $conta_y; $i++) {	
							echo "<option value='".$i."'>2014 - ".($arr_years[0]-($i-1))."</option>";
					   }							   			
				
		echo "</td>
				</tr>
				</table>";
				Html::closeForm();  		
									 
 			 echo '<div id="skins" class="form_skin" style="">';  
			 echo "<table border='0' style='width: 510px; margin-left: auto; margin-right: auto; margin-bottom: 5px; margin-top:20px;'>									
					<tr>
						<td>-- ".__('Theme','dashboard').":&nbsp;</td>
  				   </tr>
					<tr style='text-align:center;'>
						<td><div id='default-t' style='cursor:pointer;' ><img src='./img/default-t.png' alt='default'/></div></td>
						<td>&nbsp;&nbsp;</td>	
						<td><div id='material-t' style='cursor:pointer;' ><img src='./img/material-t.png' alt='material'/></div></td>
						<td>&nbsp;&nbsp;</td>				
						<td><div id='glpi-t' style='cursor:pointer;' ><img src='./img/glpi-t.png' alt='glpi'/></div></td>
						<td>&nbsp;&nbsp;</td>						
						<td><div id='graphite-t' style='cursor:pointer;' ><img src='./img/graphite-t.png' alt='graphite'/></div></td>
						<td>&nbsp;&nbsp;</td>						
						<td><div id='nature-t' style='cursor:pointer;' ><img src='./img/nature-t.png' alt='nature'/></div></td>	
						<td>&nbsp;&nbsp;</td>						
						<td><div id='trans-t' style='cursor:pointer;' ><img src='./img/trans-t.png' alt='trans'/></div></td>
					</tr>
					<tr><td height='10px'></td></tr>
					<tr style='text-align:center;'>				
						<td><button class='btn btn-primary btn-sm' type='button' id='skin-default' name='glpi_skin' value=\"Default\" onclick='submitPreset(\"theme\",\"default.css\")'> Default </button></td>
						<td>&nbsp;&nbsp;</td>		
						<td><button class='btn btn-primary btn-sm' type='button' id='skin-material' name='glpi_skin' value=\"Material\" onclick='submitPreset(\"theme\",\"material.css\")'> Material </button></td>
						<td>&nbsp;&nbsp;</td>				
						<td><button class='btn btn-primary btn-sm' type='button' id='skin-glpi' name='glpi_skin' value=\"GLPI\" onclick='submitPreset(\"theme\",\"glpi.css\")'>GLPI</button></td>
						<td>&nbsp;&nbsp;</td>										
						<td><button class='btn btn-primary btn-sm' type='button' name='glpi_skin' value=\"Graphite\" id='skin-graphite' onclick='submitPreset(\"theme\",\"graphite.css\")'>Graphite</button></td>
						<td>&nbsp;&nbsp;</td>
						<td><button class='btn btn-primary btn-sm' type='button' name='glpi_skin' value=\"Nature\" id='skin-nature' onclick='submitPreset(\"theme\",\"nature.css\")'>Nature</button></td>
						<td>&nbsp;&nbsp;</td>
						<td><button class='btn btn-primary btn-sm' type='button' name='glpi_skin' value=\"Transparent\" id='skin-trans' onclick='submitPreset(\"theme\",\"trans.css\")'>Transparent</button></td>
					</tr>
					
					<tr>
						<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
						<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style='vertical-align:bottom; height:35px;'>Background:</td>
					</tr>
						
					<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
						<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
						<td>
							<div id='theme-bg' class='theme-bg'>
								<div id='button-bg' onclick='submitPreset(\"back\",\"back.jpg\")'></div>
								<div id='button-bg1' onclick='submitPreset(\"back\",\"bg1.jpg\")'></div>
								<div id='button-bg2' onclick='submitPreset(\"back\",\"bg2.jpg\")'></div>
								<div id='button-bg3' onclick='submitPreset(\"back\",\"bg3.jpg\")'></div>
								<div id='button-bg4' onclick='submitPreset(\"back\",\"bg4.jpg\")'></div>
								<div id='button-bg5' onclick='submitPreset(\"back\",\"bg5.jpg\")'></div>
								<div id='button-bg6' onclick='submitPreset(\"back\",\"bg6.jpg\")'></div>
								<div id='button-bg7' onclick='submitPreset(\"back\",\"bg7.jpg\")'></div>
								<div id='button-bg8' onclick='submitPreset(\"back\",\"bg8.jpg\")'></div>
								<div id='button-bg9' onclick='submitPreset(\"back\",\"bg9.jpg\")'></div>
								<div id='button-bg10' onclick='submitPreset(\"back\",\"bg10.jpg\")'></div>
								<div id='button-bg11' onclick='submitPreset(\"back\",\"bg11.jpg\")'></div>
							</div>
						</td>
					</tr>
					</table>	
					</div>				

					<div id='skins' class='form1'>
					<table border='0' width=420px>	
					<tr style='text-align:center;'>	
					</tr>								
					</table>				
					</div> ";
				
			 echo '<div id="gcolors" class="form1" style="left: -14%; ">';  
			 echo "<table border='0' style='width: 460px; margin-left: auto; margin-right: auto; margin-bottom: 20px; margin-top:20px;'>									
					<tr>
						<td>-- ".__('Charts Theme','dashboard').":&nbsp;</td>
  				   </tr>
					<tr style='text-align:center;'>
						<td><div id='defaultc-t' style='cursor:pointer;' ><img src='./img/defaultc-t.png' alt='default'/></div></td>
						<td>&nbsp;&nbsp;</td>					
						<td><div id='dark-t' style='cursor:pointer;' ><img src='./img/dark-t.png' alt='dark'/></div></td>
						<td>&nbsp;&nbsp;</td>							
						<td><div id='sand-t' style='cursor:pointer;' ><img src='./img/sand-t.png' alt='sand'/></div></td>
						<td>&nbsp;&nbsp;</td>						
						<td><div id='clean-t' style='cursor:pointer;' ><img src='./img/clean-t.png' alt='clean'/></div></td>
					</tr>
					<tr><td height='10px'></td></tr>
					<tr style='text-align:center;'>				
						<td><button class='btn btn-primary btn-sm' type='button' id='default' name='gcolor' value=\"Default\" onclick='submitPreset(\"colors\",\"grid-light.js\")'> Default </button></td>
						<td>&nbsp;&nbsp;</td>						
						<td><button class='btn btn-primary btn-sm' type='button' id='dark' name='gcolor' value=\"Dark Unica\" onclick='submitPreset(\"colors\",\"dark-unica.js\")'>Dark Unica</button></td>
						<td>&nbsp;&nbsp;</td>
						<td><button class='btn btn-primary btn-sm' type='button' name='gcolor' value=\"Sand Signika\" id='sand' onclick='submitPreset(\"colors\",\"sand-signika.js\")'>Sand Signika</button></td>
						<td>&nbsp;&nbsp;</td>
						<td><button class='btn btn-primary btn-sm' type='button' name='gcolor' value=\"Clean\" id='clean' onclick='submitPreset(\"colors\",\"grid-light.js\")'>Clean</button></td>
					</tr>								
				
				</table>	";			
		//echo "</div>";				
				
		echo "</div> "; 	
																											  
?>
		<style type="text/css">
			#default-s { display:none; }
			#material-s { display:none; }
			#glpi-s{ display:none; }
			#graphite-s { display:none; }
			#nature-s { display:none; }
			#trans-s { display:none; }
			
			#defaultc-s { display:none; } 
			#dark-s { display:none; }
			#sand-s { display:none; }
			#clean-s { display:none; } 
		</style>  		
		  		
		<div id="default-s" style="position:absolute; margin-left:18%; margin-top: -45%; cursor:pointer;">
			<img src="./img/default-s.png" alt="default" />
		</div>
		<div id="material-s" style="position:absolute; margin-left:18%; margin-top: -45%; cursor:pointer;">
			<img src="./img/material-s.png" alt="default" />
		</div>
		<div id="glpi-s" style="position:absolute; margin-left:18%; margin-top: -45%; cursor:pointer;">
			<img src="./img/glpi-s.png" alt="glpi" />
		</div>   		
		<div id="graphite-s" style="position:absolute; margin-left:18%; margin-top: -45%; cursor:pointer;">
			<img src="./img/graphite-s.png" alt="graphite" />
		</div>
		<div id="nature-s" style="position:absolute; margin-left:18%; margin-top: -45%; cursor:pointer;">
			<img src="./img/nature-s.png" alt="nature" />
		</div>  
		<div id="trans-s" style="position:absolute; margin-left:18%; margin-top: -45%; cursor:pointer;">
			<img src="./img/trans-s.png" alt="nature" />
		</div>	
		
		
		<div id="defaultc-s" style="position:absolute; margin-left:18%; margin-top: -40%; cursor:pointer;">
			<img src="./img/defaultc-s.png" alt="default" />
		</div>
		<div id="dark-s" style="position:absolute; margin-left:18%; margin-top: -40%; cursor:pointer;">
			<img src="./img/dark-s.png" alt="dark" />
		</div>   		
		<div id="sand-s" style="position:absolute; margin-left:18%; margin-top: -40%; cursor:pointer;">
			<img src="./img/sand-s.png" alt="sand" />
		</div>
		<div id="clean-s" style="position:absolute; margin-left:18%; margin-top: -40%; cursor:pointer;">
			<img src="./img/clean-s.png" alt="clean" />
		</div>  	
  		
      </div>
	
<script type="text/javascript" >
$(document).ready(function() { $("#num").select2(); });

$(document).ready(function() { $("#sel_ent").select2(); });

$(document).ready(function () {
	
	$('#default-t').on("click", "img", function () {
	    //alert('You Clicked Me');
	    $('#default-s').show(); 
	});	
	$('#default-s').on("click", "img", function () {    
	    $('#default-s').hide(); 
	});	
	
	$('#material-t').on("click", "img", function () {
	    $('#material-s').show(); 
	});	
	$('#material-s').on("click", "img", function () {    
	    $('#material-s').hide(); 
	});	
	
	$('#glpi-t').on("click", "img", function () {
	    $('#glpi-s').show(); 
	});	
	$('#glpi-s').on("click", "img", function () {    
	    $('#glpi-s').hide(); 
	});
	
	$('#graphite-t').on("click", "img", function () {   
	    $('#graphite-s').show(); 
	});	
	$('#graphite-s').on("click", "img", function () {    
	    $('#graphite-s').hide(); 
	});
	
	$('#nature-t').on("click", "img", function () {
	    $('#nature-s').show(); 
	});	
	$('#nature-s').on("click", "img", function () {    
	    $('#nature-s').hide(); 
	});
	
	$('#trans-t').on("click", "img", function () {
	    $('#trans-s').show(); 
	});	
	$('#trans-s').on("click", "img", function () {    
	    $('#trans-s').hide(); 
	});	
	
	
	
		$('#defaultc-t').on("click", "img", function () {
	    //alert('You Clicked Me');
	    $('#defaultc-s').show(); 
	});	
	$('#defaultc-s').on("click", "img", function () {    
	    $('#defaultc-s').hide(); 
	});
	
		$('#dark-t').on("click", "img", function () {
	    //alert('You Clicked Me');
	    $('#dark-s').show(); 
	});	
	$('#dark-s').on("click", "img", function () {    
	    $('#dark-s').hide(); 
	});
	
	$('#sand-t').on("click", "img", function () {
	    //alert('You Clicked Me');
	    $('#sand-s').show(); 
	});	
	$('#sand-s').on("click", "img", function () {    
	    $('#sand-s').hide(); 
	});
	
		$('#clean-t').on("click", "img", function () {
	    //alert('You Clicked Me');
	    $('#clean-s').show(); 
	});	
	$('#clean-s').on("click", "img", function () {    
	    $('#clean-s').hide(); 
	});
    
});

</script>
<!-- charts -->
</div>
	
</div>
</div>
<!--</div>-->
</body>
</html>