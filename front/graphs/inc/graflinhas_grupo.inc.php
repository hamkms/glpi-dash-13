<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";
}

$data1 = $data_ini;
$data2 = $data_fin;

$unix_data1 = strtotime($data1);
$unix_data2 = strtotime($data2);

$interval = ($unix_data2 - $unix_data1) / 86400;
$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
$arr_months = array();
 $arr_monthsn = array();

if($interval <= "31") {
	
	$queryd = "
	SELECT DISTINCT   DATE_FORMAT(date, '%b-%d') AS day_l,  COUNT(id) AS nb, DATE_FORMAT(date, '%Y-%m-%d') AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND date ".$datas."
	GROUP BY day
	ORDER BY day ";

	$resultd = $DB->doQuery($queryd);

	$arr_days = array();
 $arr_daysn = array();
	
	while ($row_result = $DB->fetchAssoc($resultd))
	{
		$v_row_result = $row_result['day'];
		$arr_days[$v_row_result] = 0;		
	}

	$days = array_keys($arr_days) ;
	$quantd = array_values($arr_days);
	
	$DB->dataSeek($resultd, 0);
	while ($row_result = $DB->fetchAssoc($resultd))
	{
		$v_row_result = $row_result['day_l'];
		$arr_daysn[$v_row_result] = 0;		
	}	
}

else {
	
	$queryd = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%Y') AS day_l,  COUNT(id) AS nb, DATE_FORMAT(date, '%Y-%m') AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND date ".$datas."
	GROUP BY day
	ORDER BY day ";

	$resultd = $DB->doQuery($queryd);
	
	while ($row_result = $DB->fetchAssoc($resultd))
	{
		$v_row_result = $row_result['day'];
		$arr_months[$v_row_result] = 0;		
	}

	$months = array_keys($arr_months);
	$monthsq = array_values($arr_months);
	
	
	$DB->dataSeek($resultd, 0);	
	while ($row_result = $DB->fetchAssoc($resultd))
	{
		$v_row_result = $row_result['day_l'];
		$arr_monthsn[$v_row_result] = 0;		
	}
}

//chamados mensais
$arr_grfm = array();
$arr_opened = array();

if($interval >= "31") {

		$DB->dataSeek($resultd, 0);
		while ($row_result = $DB->fetchAssoc($resultd))
		{
			$querym = "
			SELECT DISTINCT DATE_FORMAT(glpi_tickets.date, '%b-%Y') as day_l,  COUNT(glpi_tickets.id) as nb, DATE_FORMAT(glpi_tickets.date, '%Y-%m') as day
			FROM glpi_tickets, glpi_groups_tickets
			WHERE glpi_tickets.is_deleted = '0'
			AND DATE_FORMAT(glpi_tickets.date, '%Y-%m' ) = '".$row_result['day']."'
			AND glpi_tickets.id = glpi_groups_tickets.tickets_id
			AND glpi_groups_tickets.groups_id = ".$id_grp."
			AND glpi_tickets.date ".$datas."
			". $entidade_age ."
			GROUP BY day
			ORDER BY day ";

			$resultm = $DB->doQuery($querym);
			$row_result2 = $DB->fetchAssoc($resultm);

			$v_row_result = $row_result['day'];
			if(($row_result2['nb'] ?? '') != '') {
				$arr_grfm[$v_row_result] = $row_result2['nb'];
			}
			else {
				$arr_grfm[$v_row_result] = 0;
			}
		}

		$arr_opened = $arr_grfm;
		$label = json_encode(array_keys($arr_monthsn), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
}

else {
		$DB->dataSeek($resultd, 0);
		while ($row_result = $DB->fetchAssoc($resultd))
		{
			$querym = "
			SELECT DISTINCT DATE_FORMAT(glpi_tickets.date, '%b-%d') as day_l,  COUNT(glpi_tickets.id) as nb, DATE_FORMAT(glpi_tickets.date, '%Y-%m-%d') as day
			FROM glpi_tickets, glpi_groups_tickets
			WHERE glpi_tickets.is_deleted = '0'
			AND DATE_FORMAT(glpi_tickets.date, '%Y-%m-%d' ) = '".$row_result['day']."'
			AND glpi_tickets.id = glpi_groups_tickets.tickets_id
			AND glpi_groups_tickets.groups_id = ".$id_grp."
			AND glpi_tickets.date ".$datas."
			". $entidade_age ."
			GROUP BY day
			ORDER BY day ";

			$resultm = $DB->doQuery($querym);
			$row_result2 = $DB->fetchAssoc($resultm);

			$v_row_result = $row_result['day'];
			if(($row_result2['nb'] ?? '') != '') {
				$arr_grfm[$v_row_result] = $row_result2['nb'];
			}
			else {
				$arr_grfm[$v_row_result] = 0;
			}
		}

		$arr_opened = $arr_grfm;
		$label = json_encode(array_keys($arr_daysn), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
}

$quant_o = array_values($arr_opened) ;
$quant_o2 = json_encode(array_map('intval', $quant_o), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$opened = array_sum($quant_o);

// closed
$status = "('5','6')";
$arr_grff = array();

// fechados mensais
if($interval >= "31") {

	// fechados mensais
	$queryf = "
	SELECT DISTINCT DATE_FORMAT( glpi_tickets.closedate, '%b-%Y' ) AS day_l, DATE_FORMAT( glpi_tickets.closedate, '%Y-%m' ) AS day, COUNT(glpi_tickets.id) AS nb
	FROM glpi_tickets, glpi_groups_tickets
	WHERE glpi_tickets.closedate ".$datas."
	AND glpi_tickets.status = 6	
	AND glpi_tickets.id = glpi_groups_tickets.tickets_id
	AND glpi_groups_tickets.groups_id = ".$id_grp."
	". $entidade_age ."
	GROUP BY day
	ORDER BY day";
	
	$resultf = $DB->doQuery($queryf);
	
	while ($row_result = $DB->fetchAssoc($resultf)) {
	
		$v_row_result = $row_result['day'];
		if($row_result['nb'] != '') {
			$arr_grff[$v_row_result] = $row_result['nb'];
		}
		else {
			$arr_grff[$v_row_result] = 0;
		}
	}
	
	$arr_closed = array_unique(array_merge($arr_months,$arr_grff));
	$label = json_encode(array_keys($arr_monthsn), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
 }

else {

		$DB->dataSeek($resultd, 0);
		while ($row_result = $DB->fetchAssoc($resultd))
		{
			$queryf = "
			SELECT DISTINCT DATE_FORMAT(glpi_tickets.closedate, '%b-%d') as day_l,  COUNT(glpi_tickets.id) as nb, DATE_FORMAT(glpi_tickets.closedate, '%Y-%m-%d') as day
			FROM glpi_tickets, glpi_groups_tickets
			WHERE glpi_tickets.is_deleted = '0'
			AND DATE_FORMAT(glpi_tickets.closedate, '%Y-%m-%d' ) = '".$row_result['day']."'
			AND glpi_tickets.id = glpi_groups_tickets.tickets_id
			AND glpi_tickets.date ".$datas."
			AND glpi_groups_tickets.groups_id = ".$id_grp."
			". $entidade_age ."
			GROUP BY day
			ORDER BY day ";

			$resultf = $DB->doQuery($queryf);
			$row_result2 = $DB->fetchAssoc($resultf);

			$v_row_result = $row_result['day'];
			
			if(($row_result2['nb'] ?? '') != '') {
				$arr_grff[$v_row_result] = $row_result2['nb'];
			}
			else {
				$arr_grff[$v_row_result] = 0;
			}
		}
		$arr_closed = $arr_grff;
		$label = json_encode(array_keys($arr_daysn), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
}

$quant_c = array_values($arr_closed) ;
$quant_c2 = json_encode(array_map('intval', $quant_c), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$closed = array_sum($quant_c);


//backlog
if($interval >= "31") {
	
   $queryb = "
	SELECT COUNT(glpi_tickets.id) as nb
	FROM glpi_tickets, glpi_groups_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date < '".$data_ini." 00:00:00'
	". $entidade_age ."
   AND glpi_groups_tickets.groups_id = ".$id_grp."
   AND glpi_tickets.id = glpi_groups_tickets.tickets_id
	AND glpi_tickets.status <> 6 ";
	
	$resultb = $DB->doQuery($queryb);
	$row_result2 = $DB->fetchAssoc($resultb);
	
	//$arr_bak[] = $row_result2['nb'];	
	//$back_ini = array_sum($arr_bak);
	$back_ini = $row_result2['nb'] ?? 0;

	$conta = count($quant_o);
	$arr_bk[0] = $back_ini + ($quant_o[0] - $quant_c[0]);
	
	for ($i=1; $i < ($conta); $i++) {
		$j = $i-1;
		$arr_bk[$i] = $arr_bk[$j] + ($quant_o[$i] - $quant_c[$i]);	
	}

}

else {
	
	$queryb = "
	SELECT COUNT(glpi_tickets.id) as nb
	FROM glpi_tickets, glpi_groups_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date < '".$data_ini." 00:00:00'
	". $entidade_age ."
	AND glpi_groups_tickets.groups_id = ".$id_grp."
   AND glpi_tickets.id = glpi_groups_tickets.tickets_id
	AND glpi_tickets.status <> 6 ";

	$resultb = $DB->doQuery($queryb);
	$row_result2 = $DB->fetchAssoc($resultb);

	//$arr_bak[] = $row_result2['nb'];	
	//$back_ini = array_sum($arr_bak);
	$back_ini = $row_result2['nb'] ?? 0;
	
	$conta = count($quant_o);
	//$arr_bk[0] = ($quant_o[0] - $quant_c[0]);
	$arr_bk[0] = $back_ini + ($quant_o[0] - $quant_c[0]);
	
	for ($i=1; $i < ($conta); $i++) {
		$j = $i-1;
		$arr_bk[$i] = $arr_bk[$j] + ($quant_o[$i] - $quant_c[$i]);	
	}
}

$back = json_encode(array_map('intval', $arr_bk), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

/*$conta = count($quant_c);
$arr_bk[0] = $back_ini;

for ($i=1; $i < ($conta); $i++) {
	$j = $i-1;
	$arr_bk[$i] = $arr_bk[$j] + ($quant_o[$j] - $quant_c[$j]);	
}*/

$titleJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$openedNameJson = json_encode(__('Opened','dashboard') . ' (' . $opened . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$closedNameJson = json_encode(__('Closed','dashboard') . ' (' . $closed . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$backlogNameJson = json_encode(__('Backlog','dashboard') . ' (' . end($arr_bk) . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var opened = __OPENED__;
	var closed = __CLOSED__;
	var backlog = __BACKLOG__;
	var chartTitle = __TITLE__;
	var openedName = __OPENED_NAME__;
	var closedName = __CLOSED_NAME__;
	var backlogName = __BACKLOG_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf_linhas', {
		title: {
			text: chartTitle
		},
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		legend: {
			show: false
		},
		grid: {
			left: 16,
			right: 30,
			top: 64,
			bottom: 60,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: categories,
			axisLabel: {
				rotate: -55,
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		yAxis: {
			type: 'value',
			min: 0,
			minInterval: 1,
			name: chartTitle,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: [{
			name: openedName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: opened
		}, {
			name: closedName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: closed
		}, {
			name: backlogName,
			type: 'line',
			smooth: true,
			color: '#db5e5e',
			lineStyle: {
				width: 3
			},
			data: backlog
		}]
	}, {
		height: 460
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $label, $script);
$script = str_replace('__OPENED__', $quant_o2, $script);
$script = str_replace('__CLOSED__', $quant_c2, $script);
$script = str_replace('__BACKLOG__', $back, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__OPENED_NAME__', $openedNameJson, $script);
$script = str_replace('__CLOSED_NAME__', $closedNameJson, $script);
$script = str_replace('__BACKLOG_NAME__', $backlogNameJson, $script);

echo $script;

?>
