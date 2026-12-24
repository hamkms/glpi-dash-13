<?php
global $DB, $CFG_GLPI;

require_once __DIR__ . "/../inc/functions.php";

if (!Session::getLoginUserID()) { Session::checkLoginUser(); }
Session::checkRight("profile", READ);

# entity
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');
$activeAssetEntities = array_map('intval', $_SESSION['glpiactiveentities'] ?? []);
$selectedAssetEntity = (int) $sel_ent;
if ($sel_ent !== '' && $sel_ent !== null && $selectedAssetEntity !== -1 && in_array($selectedAssetEntity, $activeAssetEntities, true)) {
	$sel_ent = $selectedAssetEntity;
} else {
	$sel_ent = '';
}

$asset = '';

//select entity
if($sel_ent == '' || $sel_ent == -1) {	

	$ent = implode(",",$activeAssetEntities);
	if ($ent === '') {
		$ent = '-1';
	}

	$ent_comp = "AND glpi_computers.entities_id IN (".$ent.")"; 
	$ent_mon = "AND glpi_monitors.entities_id IN (".$ent.")";
	$ent_print = "AND glpi_printers.entities_id IN (".$ent.")";
	$ent_net = "AND glpi_networkequipments.entities_id IN (".$ent.")";
	$ent_peri = "AND glpi_peripherals.entities_id IN (".$ent.")";
	$ent_phone = "AND glpi_phones.entities_id IN (".$ent.")";
	$ent_soft = "AND glpi_softwares.entities_id IN (".$ent.")";
	$ent_cons = "WHERE entities_id IN (".$ent.")";
	$ent_global = "AND glpi_". strtolower($asset)."s.entities_id IN (".$ent.")";
	$ent_global1 = "AND glpi_tickets.entities_id IN (".$ent.")";
	$ent = "AND entities_id IN (".$ent.")";
	$entidade1 = "";
	
}	

else {
	$ent_comp = "AND glpi_computers.entities_id IN (".$sel_ent.")"; 
	$ent_mon = "AND glpi_monitors.entities_id IN (".$sel_ent.")";
	$ent_print = "AND glpi_printers.entities_id IN (".$sel_ent.")";
	$ent_net = "AND glpi_networkequipments.entities_id IN (".$sel_ent.")";
	$ent_peri = "AND glpi_peripherals.entities_id IN (".$sel_ent.")";
	$ent_phone = "AND glpi_phones.entities_id IN (".$sel_ent.")";
	$ent_soft = "AND glpi_softwares.entities_id IN (".$sel_ent.")";
	$ent_cons = "WHERE entities_id IN (".$sel_ent.")";
	$ent_global = "AND glpi_". strtolower($asset)."s.entities_id IN (".$sel_ent.")";
	$ent_global1 = "AND glpi_tickets.entities_id IN (".$sel_ent.")";
	$ent = "AND entities_id IN (".$sel_ent.")";
	}

	if (isset($_GET['section'])) {
	$sectionIncludes = [
		'computers' => [['comp_os.php', 'graf_os', 'col-md-6 col-sm-6', 'min-height:500px;'], ['comp_cat.php', 'graf_cat', 'col-md-6 col-sm-6', 'min-height:500px;'], ['comp_manuf.php', 'graf_manufac', 'well col-md-12', 'margin-top:25px;'], ['comp_ticket.php', 'graf_ticket', 'well col-md-12', 'margin-top:20px;'], ['comp_cpu.php', null, 'well col-md-12', 'margin-top:25px;']],
		'monitors' => [['mon_manuf.php', 'graf_mon1', 'col-md-6 col-sm-6', 'min-height:500px;'], ['mon_model.php', 'graf_mon2', 'col-md-6 col-sm-6', 'min-height:500px;'], ['inventory_report.php', null, 'well col-md-12', 'margin-top:25px;', 'Monitor']],
		'printers' => [['printer_manuf.php', 'graf_printer1', 'col-md-6 col-sm-6', 'min-height:500px;'], ['printer_model.php', 'graf_printer2', 'col-md-6 col-sm-6', 'min-height:500px;', null], ['inventory_report.php', null, 'well col-md-12', 'margin-top:25px;', 'Printer']],
		'net' => [['net_manuf.php', 'graf_net1', 'col-md-6 col-sm-6', 'min-height:500px;'], ['net_model.php', 'graf_net2', 'col-md-6 col-sm-6', 'min-height:500px;', null], ['inventory_report.php', null, 'well col-md-12', 'margin-top:25px;', 'NetworkEquipment']],
		'phone' => [['phone_manuf.php', 'graf_phone1', 'col-md-6 col-sm-6', 'min-height:500px;'], ['phone_model.php', 'graf_phone2', 'col-md-6 col-sm-6', 'min-height:500px;', null], ['phone_report.php', 'phones_report', 'col-md-12 col-sm-12 well', 'margin-top:25px;']],
		'peripheral' => [['perip_manuf.php', 'graf_perip1', 'col-md-6 col-sm-6', 'min-height:500px;'], ['perip_model.php', 'graf_perip2', 'col-md-6 col-sm-6', 'min-height:500px;', null], ['inventory_report.php', null, 'well col-md-12', 'margin-top:25px;', 'Peripheral']],
		'soft' => [['soft_manuf.php', 'graf_soft1', 'col-md-6 col-sm-6', 'min-height:500px;'], ['soft_install.php', 'graf_soft2', 'col-md-6 col-sm-6', 'min-height:500px;', null], ['inventory_report.php', null, 'well col-md-12', 'margin-top:25px;', 'Software']],
		'cart' => [['cart_manuf.php', 'graf_cart1', 'col-md-12 col-sm-12', 'min-height:500px;width:98%;'], ['cart_quant.php', 'graf_cart2', 'col-md-12 col-sm-12 well', 'margin-top:25px;']],
		'consum' => [['consumables.php', 'graf_consum1', 'well col-md-12', 'min-height:500px;width:98%;']],
		'global' => [['global_assets.php', 'graf_global1', 'col-md-12 col-sm-12', 'min-height:500px;width:98%;'], ['global_tickets.php', 'asset_tickets', 'col-md-12 col-sm-12 well', 'margin-top:25px;']],
	];
	$section = (string) $_GET['section'];
	if (!isset($sectionIncludes[$section])) {
		http_response_code(400);
		exit;
	}
	foreach ($sectionIncludes[$section] as $include) {
		[$file, $id, $class, $style] = $include;
		if (!empty($include[4])) {
			$inventoryReportType = $include[4];
		}
		echo '<div' . ($id ? ' id="' . $id . '"' : '') . ' class="' . $class . '" style="' . $style . '">';
		include __DIR__ . '/' . $file;
		echo '</div>';
	}
	exit;
}

//Count assets 
function conta($asset, $sel_ent, $activeAssetEntities) {

	global $DB;
	
	if($sel_ent == '' || $sel_ent == -1) {
		
		$ent = implode(",",$activeAssetEntities);
		if ($ent === '') {
			$ent = '-1';
		}
		$ent_global= "AND entities_id IN (".$ent.")";	
	}
	else {
		$ent_global = "AND entities_id IN (".$sel_ent.")";
	}
	
	$query = "
	SELECT count(id) AS id
	FROM glpi_".$asset."
	WHERE is_deleted = 0
	AND is_template = 0 
	".$ent_global." ";
	
	$result = $DB->doQuery($query);
	$total = $DB->result($result,0,'id');
	
	if($total != "") {
		return $total;
	}
	
	else {
		return "0";
	}
}	

// Count cartridges and consumables
function conta1($asset, $sel_ent, $activeAssetEntities) {

	global $DB;
	
	if($sel_ent == '' || $sel_ent == -1) {
		
		$ent = implode(",",$activeAssetEntities);
		if ($ent === '') {
			$ent = '-1';
		}
		$ent_global= "WHERE entities_id IN (".$ent.")";
	}
	else {
		$ent_global = "WHERE entities_id IN (".$sel_ent.")";
	}
	
	$query = "
	SELECT count(id) AS id
	FROM glpi_".$asset." 
	".$ent_global." ";
	
	$result = $DB->doQuery($query);
	$total = $DB->result($result,0,'id');
	
	if($total != "") {
		return $total;
	}
	
	else {
		return "0";
	}	
}	

//all assets - global
$arr_assets =  array('computers', 'monitors', 'printers', 'networkequipments', 'phones', 'peripherals');
$global = 0;

foreach($arr_assets as $asset) {
	
	if($sel_ent == '' || $sel_ent == -1) {
		$ent = implode(",",$activeAssetEntities);
		if ($ent === '') {
			$ent = '-1';
		}
		$ent_global= "AND entities_id IN (".$ent.")";
	}
	else {
		$ent_global = "AND entities_id IN (".$sel_ent.")";
	}	
	
	$query = "
	SELECT count(id) AS id
	FROM glpi_".$asset."
	WHERE is_deleted = 0
	AND is_template = 0 
	".$ent_global." ";
	
	$result = $DB->doQuery($query);
	$total = $DB->result($result,0,'id');
	
	$global += (int) $total;
}


?>        

<html data-asset-loading-message="<?php echo htmlspecialchars(__('Loading...'), ENT_QUOTES, 'UTF-8'); ?>" data-asset-error-message="<?php echo htmlspecialchars(__('Unable to load this section'), ENT_QUOTES, 'UTF-8'); ?>">
<head>
<meta content="text/html; charset=UTF-8" http-equiv="content-type">
<title> GLPI - <?php echo __('Assets'); ?> </title>
<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7">
<meta http-equiv="content-language" content="en-us">
<meta charset="utf-8">

<link rel="icon" href="../img/dash.ico" type="image/x-icon" />
<link rel="shortcut icon" href="../img/dash.ico" type="image/x-icon" />
<link href="../css/styles.css" rel="stylesheet" type="text/css">
<link href="../css/bootstrap.css" rel="stylesheet" type="text/css">
<link href="../css/bootstrap-responsive.css" rel="stylesheet" type="text/css">
<link href="../css/font-awesome.css" type="text/css" rel="stylesheet" />
<script src="../js/jquery.min.js" type="text/javascript"></script>
<script>window.jQuery && (window.$ = window.jQuery);</script>
<script src="../js/highcharts.js"></script>
<script src="../js/echarts.min.js"></script>
<script src="../js/dashboard-echarts.js?v=20261224.1"></script>
<?php $chartTheme = dashboard_allowed_chart_theme($_SESSION['charts_colors'] ?? ''); ?>
<script src="../js/themes/<?php echo $chartTheme; ?>"></script>
<?php $styleName = dashboard_allowed_theme($_SESSION['style'] ?? ''); ?>
<?php echo '<link rel="stylesheet" type="text/css" href="../css/style-'.$styleName.'">';  ?>
<?php if ($styleName === 'default.css') { ?>
<link rel="stylesheet" type="text/css" href="../css/style-default.css">
<?php } ?>
<script src="../js/glpi12-theme.js"></script>
<script src="../js/modules/exporting.js"></script>

<script src="../js/media/js/jquery.dataTables.min.js"></script>
<link href="../js/media/css/dataTables.bootstrap.css" type="text/css" rel="stylesheet" />
<script src="../js/media/js/dataTables.bootstrap.js"></script>

<script src="../js/extensions/Buttons/js/dataTables.buttons.min.js"></script>
<script src="../js/extensions/Buttons/js/buttons.html5.min.js"></script>
<script src="../js/extensions/Buttons/js/buttons.bootstrap.min.js"></script>
<script src="../js/extensions/Buttons/js/buttons.print.min.js"></script>

<script src="../js/extensions/Select/js/dataTables.select.min.js"></script>
<link href="../js/extensions/Select/css/select.bootstrap.css" type="text/css" rel="stylesheet" />

<style type="text/css">		
	select { width: 60px; }
	table.dataTable { empty-cells: show; }
   a:link, a:visited, a:active { text-decoration: none;}
</style>

<link rel="stylesheet" type="text/css" href="../css/glpi12.css?v=20261224.2">
<script src="../js/glpi12-bridge.js"></script>
<script src="../js/assets.js?v=20261216.4" defer></script>

</head>

<body class="dashboard-assets-page">
	<div id='content' style="float:none; margin: <?php echo margins(); ?> ;">
		<div id="tabela_assets" class="tab_assets asset-selector-card">
	        <table id="assets" class="assets" border="0" cellpadding="3" style="font-size:14px;">
	          <tbody>	         
			  <tr>
				<?php
				$illustrationSprite = htmlspecialchars($CFG_GLPI['root_doc'] . '/lib/glpi-project/illustrations/glpi-illustrations-icons.svg', ENT_QUOTES, 'UTF-8');
				$assetIcons = [
					['computers', _n('Computer', 'Computers', 2), 'asset-desktop-2'],
					['monitors', _n('Monitor', 'Monitors', 2), 'asset-desktop-1'],
					['printers', _n('Printer', 'Printers', 2), 'asset-printer'],
					['net', _n('Network', 'Networks', 2), 'asset-network-equipment'],
					['phone', _n('Phone', 'Phones', 2), 'asset-phone'],
					['peripheral', _n('Device', 'Devices', 2), 'asset-lost'],
					['soft', _n('Software', 'Softwares', 2), 'gantt'],
					['cart', __('Cartridges', 'dashboard'), 'items-export'],
					['consum', _n('Consumable', 'Consumables', 2), 'inventory-numbers'],
					['global', __('Global'), 'generic-objects'],
				];
				foreach ($assetIcons as [$sectionId, $label, $symbolId]) {
					$safeSection = htmlspecialchars($sectionId, ENT_QUOTES, 'UTF-8');
					$safeLabel = htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8');
					$safeSymbol = htmlspecialchars($symbolId, ENT_QUOTES, 'UTF-8');
				?>
					<td class="asset-icon-cell" nowrap>
						<button type="button" class="asset-icon" data-asset-section="<?php echo $safeSection; ?>" aria-label="<?php echo $safeLabel; ?>" title="<?php echo $safeLabel; ?>">
							<svg aria-hidden="true" focusable="false"><use href="<?php echo $illustrationSprite . '#' . $safeSymbol; ?>"></use></svg>
						</button>
					</td>
				<?php } ?>
	            </tr>  
            <tr>
				<?php
				$assetCounts = [
					['computers', __('Computers'), conta('computers', $sel_ent, $activeAssetEntities)],
					['monitors', __('Monitors'), conta('monitors', $sel_ent, $activeAssetEntities)],
					['printers', __('Printers'), conta('printers', $sel_ent, $activeAssetEntities)],
					['net', __('Networks'), conta('networkequipments', $sel_ent, $activeAssetEntities)],
					['phone', __('Phones'), conta('phones', $sel_ent, $activeAssetEntities)],
					['peripheral', __('Devices'), conta('peripherals', $sel_ent, $activeAssetEntities)],
					['soft', __('Softwares'), conta('softwares', $sel_ent, $activeAssetEntities)],
					['cart', __('Cartridges', 'dashboard'), conta1('cartridgeitems', $sel_ent, $activeAssetEntities)],
					['consum', __('Consumables'), conta1('consumableitems', $sel_ent, $activeAssetEntities)],
					['global', __('Global'), $global],
				];
				foreach ($assetIcons as [$sectionId, $label, $symbolId]) {
					$safeLabel = htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8');
					$safeSection = htmlspecialchars($sectionId, ENT_QUOTES, 'UTF-8');
					$count = match ($sectionId) {
						'computers' => conta('computers', $sel_ent, $activeAssetEntities),
						'monitors' => conta('monitors', $sel_ent, $activeAssetEntities),
						'printers' => conta('printers', $sel_ent, $activeAssetEntities),
						'net' => conta('networkequipments', $sel_ent, $activeAssetEntities),
						'phone' => conta('phones', $sel_ent, $activeAssetEntities),
						'peripheral' => conta('peripherals', $sel_ent, $activeAssetEntities),
						'soft' => conta('softwares', $sel_ent, $activeAssetEntities),
						'cart' => conta1('cartridgeitems', $sel_ent, $activeAssetEntities),
						'consum' => conta1('consumableitems', $sel_ent, $activeAssetEntities),
						'global' => $global,
					};
						echo '<td class="asset-count-cell" nowrap><a href="#" data-asset-section="' . $safeSection . '">' . $safeLabel . '<br>' . (int) $count . '</a></td>';
				}
				?>
	            </tr>                                 
	          </tbody>
	        </table>
			</div>
	</div>

<div id='container-fluid' style="margin: 0; float:none;"> 
	<div id='charts_assets' style="col-md-12 fluid">		    	    	   		 	      		 	
	
				<div id="computers" class="col-md-12 col-sm-12" style="display:none; margin:auto; float:none; color:#000;">
					<div class="asset-section-content"></div>
				</div>
						
					<div id="monitors" style="display:none; margin:auto; float:none;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>
			
					<div id="printers" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>

		
					<div id="net" style="display:none; margin: auto; float:none;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>
	
					<div id="phone" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>				
						
					<div id="peripheral" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>			
					
					<div id="soft" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>							
				
					<div id="cart" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>
					
					<div id="consum" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>
				
					<div id="global" style="display:none; margin: auto;" class="col-md-12 col-sm-12">
						<div class="asset-section-content"></div>
					</div>	 
		<!--</div>-->	
	</div>
</div>		

<!-- Highcharts export xls, csv -->
<script src="../js/export-csv.js"></script>

</body>
</html>
