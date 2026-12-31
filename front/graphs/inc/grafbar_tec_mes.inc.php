<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
}

# entity
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$_SESSION['glpiID']."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');

if($sel_ent == '' || $sel_ent == -1) {
	//get user entities
	$entities = $_SESSION['glpiactiveentities'];
	$ent = implode(",",$entities);

	$entidade = "AND glpi_tickets.entities_id IN (".$ent.")";
}

else {
	$entidade = "AND glpi_tickets.entities_id IN (".$sel_ent.")";
}

//get techs list
$sql_tec = "
SELECT count( glpi_tickets.id ) AS conta, glpi_tickets_users.`users_id` AS id, glpi_users.firstname AS name, glpi_users.realname AS sname
FROM `glpi_tickets_users`, glpi_tickets, glpi_users
WHERE glpi_tickets.id = glpi_tickets_users.`tickets_id`
AND glpi_tickets_users.users_id = glpi_users.id
AND glpi_tickets_users.type = 2
AND glpi_tickets.date ".$datas."
".$entidade."
GROUP BY `users_id`
ORDER BY conta DESC ";

$query_tec = $DB->doQuery($sql_tec);

//$techs = array();
$arr_techs = array();

while ($row = $DB->fetchAssoc($query_tec)) {
	
	//$techs[] = $row['id'];
	$v_row_result = $row['name']." ".$row['sname'];
	$arr_techs[$v_row_result] = 0;	
}	

	
$sql_counts = "
SELECT glpi_tickets_users.`users_id` AS id,
SUM(glpi_tickets.status <> 6) AS conta_open,
SUM(glpi_tickets.status = 6) AS conta_close
FROM `glpi_tickets_users`, glpi_tickets, glpi_users
WHERE glpi_tickets.id = glpi_tickets_users.`tickets_id`
AND glpi_tickets.date ".$datas."
AND glpi_tickets_users.users_id = glpi_users.id
AND glpi_tickets_users.type = 2
AND glpi_tickets.is_deleted = 0
".$entidade."
GROUP BY glpi_tickets_users.`users_id`";

$query_counts = $DB->doQuery($sql_counts);

$arr_counts = array();
while ($row_counts = $DB->fetchAssoc($query_counts)) {
	$arr_counts[$row_counts['id']] = $row_counts;
}

$DB->dataSeek($query_tec, 0);
while ($row_result = $DB->fetchAssoc($query_tec)) {
	$v_row_result = $row_result['name']." ".$row_result['sname'];
	if(isset($arr_counts[$row_result['id']])) {
		$arr_open[$v_row_result] = (int) $arr_counts[$row_result['id']]['conta_open'];
		$arr_close[$v_row_result] = (int) $arr_counts[$row_result['id']]['conta_close'];
	}
	else {
		$arr_open[$v_row_result] = 0;
		$arr_close[$v_row_result] = 0;
	}
}

//$contador = $DB->numrows($query_open);
$count = count($arr_techs);

if($count > 0) {
	$contador = $count;
}
else {
	$contador = 0;	
}

//chart height
if($contador > 9) {	
	$height = '1300';	
}
else {
	$height = '800';
}

if($contador > 0) {
	
	$arr_name = array_keys($arr_techs);
	$arr_open2 = array_values($arr_open);
	$arr_close2 = array_values($arr_close);
	
	//create array with values and array for sort names
	for($i=0; $i < count($arr_techs); $i++ ) {	
		$arr_cham[$arr_name[$i]] = $arr_open2[$i].",".$arr_close2[$i];
		$arr_cham_t[$arr_name[$i]] = $arr_open2[$i] + $arr_close2[$i];
	}
	

	//function to array_filter
	function limpa($var)
	{
	   if($var != "0,0") {
	   	 return $var;
	 	}
	}
	
	$arr_cham2 = array_filter($arr_cham, "limpa");
	$arr_cham_t2 = array_filter($arr_cham_t, "limpa");
	
	$arr_val = array_values($arr_cham2);	


	//dividir valores do array com virgulas
	for($i=0; $i < count($arr_cham2) ;$i++) {		
		$vals1 = preg_split("/[\s,]+/",$arr_val[$i]);
		$arr_cham_op2[$i] = $vals1[0];	
		$arr_cham_cl2[$i] = $vals1[1];	
	}	

$categories = json_encode(array_keys($arr_cham2), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$openedJson = json_encode(array_map('intval', array_values($arr_cham_op2)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$closedJson = json_encode(array_map('intval', array_values($arr_cham_cl2)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$openedNameJson = json_encode(__('Opened','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$closedNameJson = json_encode(__('Closed','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

	$script = <<<'HTML'
	<script type='text/javascript'>

	$(function () {

		if (!window.dashboardChart) {
			return;
		}

		var categories = __CATEGORIES__;
		var opened = __OPENED__;
		var closed = __CLOSED__;
		var openedName = __OPENED_NAME__;
		var closedName = __CLOSED_NAME__;

		function themeColor(name, fallback) {
			var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
			value = value ? value.replace(/^\s+|\s+$/g, '') : '';
			return value || fallback;
		}

		window.dashboardChart('graf1', {
			tooltip: {
				trigger: 'axis',
				axisPointer: {
					type: 'shadow'
				}
			},
			legend: {
				data: [openedName, closedName]
			},
			grid: {
				left: 16,
				right: 30,
				top: 30,
				bottom: 40,
				containLabel: true
			},
			yAxis: {
				type: 'category',
				data: categories,
				inverse: true,
				axisLabel: {
					color: themeColor('--dashboard-text', '#252b36')
				}
			},
			xAxis: {
				type: 'value',
				min: 0,
				minInterval: 1,
				axisLabel: {
					color: themeColor('--dashboard-muted', '#687385')
				}
			},
			series: [
				{
					name: openedName,
					type: 'bar',
					stack: 'total',
					colorBy: 'data',
					barMaxWidth: 56,
					itemStyle: {
						borderColor: '#fff',
						borderWidth: 1
					},
					label: {
						show: true,
						color: themeColor('--dashboard-text', '#252b36')
					},
					data: opened
				},
				{
					name: closedName,
					type: 'bar',
					stack: 'total',
					colorBy: 'data',
					barMaxWidth: 56,
					itemStyle: {
						borderColor: '#fff',
						borderWidth: 1
					},
					label: {
						show: true,
						color: themeColor('--dashboard-text', '#252b36')
					},
					data: closed
				}
			]
		}, {
			height: __HEIGHT__
		});
	});

	</script>
HTML;

	$script = str_replace('__CATEGORIES__', $categories, $script);
	$script = str_replace('__OPENED__', $openedJson, $script);
	$script = str_replace('__CLOSED__', $closedJson, $script);
	$script = str_replace('__OPENED_NAME__', $openedNameJson, $script);
	$script = str_replace('__CLOSED_NAME__', $closedNameJson, $script);
	$script = str_replace('__HEIGHT__', (string) $height, $script);

	echo $script;
	}
		?>
