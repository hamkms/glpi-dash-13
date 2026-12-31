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

if($interval <= "31") {
	
	$queryd = "
	SELECT DISTINCT   DATE_FORMAT(date, '%b-%d') AS day_l,  COUNT(id) AS nb, DATE_FORMAT(date, '%Y-%m-%d') AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day ";

	$resultd = $DB->doQuery($queryd);

	$arr_days = array();
	while ($row_result = $DB->fetchAssoc($resultd))
	{
		$v_row_result = $row_result['day'];
		$arr_days[$v_row_result] = $row_result['nb'];
	}

	$days = array_keys($arr_days) ;
	$quantd = array_values($arr_days) ;

}

//chamados mensais
$arr_grfm = array();
$resultm = null;

if($interval >= "31") {

	$querym = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%Y') as day_l,  COUNT(id) as nb, DATE_FORMAT(date, '%y-%m') as day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day ";

	$resultm = $DB->doQuery($querym);

	while ($row_result = $DB->fetchAssoc($resultm)) {
		$v_row_result = $row_result['day_l'];
		$arr_grfm[$v_row_result] = $row_result['nb'];
	}

}

else {

		$DB->dataSeek($resultd, 0);
		while ($row_result = $DB->fetchAssoc($resultd))
		{
			$querym = "
			SELECT DISTINCT DATE_FORMAT(date, '%b-%d') as day_l,  COUNT(id) as nb, DATE_FORMAT(date, '%Y-%m-%d') as day
			FROM glpi_tickets
			WHERE glpi_tickets.is_deleted = '0'
			AND DATE_FORMAT( date, '%Y-%m-%d' ) = '".$row_result['day']."'
			".$entidade."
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
}

$grfm = array_keys($arr_grfm) ;
$quantm = array_values($arr_grfm) ;

$grfm3 = json_encode($grfm, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantm2 = json_encode(array_map('intval', $quantm), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$opened = array_sum($quantm);


//array to compare months
$arr_month = array();

if ($resultm) {
	$DB->dataSeek($resultm, 0);

	while ($row_result = $DB->fetchAssoc($resultm)){
		$v_row_result = $row_result['day_l'];
		$arr_month[$v_row_result] = 0;
	}
}

$arr_grfa = array();

if($interval >= "31") {

	$querya = "
	SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day  ";

	$resulta = $DB->doQuery($querya);
}
else {

	$querya = "
	SELECT DISTINCT DATE_FORMAT( date, '%b-%d' ) AS day_l, DATE_FORMAT( date, '%Y-%m-%d' ) AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day  ";

	$resulta = $DB->doQuery($querya);
}

if($interval >= "31") {

	while ($row_result = $DB->fetchAssoc($resulta))
	{
		$querya2 = "
		SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day, count(id) AS nb
		FROM glpi_tickets
		WHERE solvedate IS NOT NULL
		AND time_to_resolve IS NOT NULL
		AND solvedate > time_to_resolve
		AND is_deleted = 0
		AND glpi_tickets.date ".$datas."
		AND DATE_FORMAT( date, '%b-%y' ) = '".$row_result['day_l']."'
		".$entidade."
		GROUP BY day
		ORDER BY day";

		$resulta2 = $DB->doQuery($querya2);
		$row_result2 = $DB->fetchAssoc($resulta2);

		$v_row_result = $row_result['day_l'];
		if(($row_result2['nb'] ?? '') != '') {
			$arr_grfa[$v_row_result] = $row_result2['nb'];
		}
	   else {
			$arr_grfa[$v_row_result] = 0;
		}
	}
}

else {

		$DB->dataSeek($resultd, 0);
		while ($row_result = $DB->fetchAssoc($resulta)) {

		$querya2 = "
		SELECT FROM_UNIXTIME(UNIX_TIMESTAMP(`solvedate`),'%Y-%m-%d') AS day, COUNT(id) AS nb
		FROM glpi_tickets
		WHERE solvedate IS NOT NULL
		AND time_to_resolve IS NOT NULL
		AND solvedate > time_to_resolve
		AND glpi_tickets.date ".$datas."
		AND DATE_FORMAT( solvedate, '%Y-%m-%d' ) = '".$row_result['day']."'
		".$entidade."
		GROUP BY day
		ORDER BY day";

		$resulta2 = $DB->doQuery($querya2);
		$row_result2 = $DB->fetchAssoc($resulta2);

		$v_row_result = $row_result['day'];
		if(($row_result2['nb'] ?? '') != '') {
			$arr_grfa[$v_row_result] = $row_result2['nb'];
		}
		else {
			$arr_grfa[$v_row_result] = 0;
		}
	}
}

$grfa = array_keys($arr_grfa) ;
$quanta = array_values($arr_grfa) ;

$grfa3 = json_encode($grfa, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quanta2 = json_encode(array_map('intval', $quanta), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$late = array_sum($quanta);


// solucionados
$arr_grfs = array();

if($interval >= "31") {
	$querys = "
	SELECT DISTINCT DATE_FORMAT( solvedate, '%b-%y' ) AS day_l, DATE_FORMAT( solvedate, '%y-%m' ) AS day, COUNT(id) as nb
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.solvedate ".$datas."
	AND glpi_tickets.solvedate IS NOT NULL
	".$entidade."
	GROUP BY day
	ORDER BY day ";

	$results = $DB->doQuery($querys);

	while ($row_result = $DB->fetchAssoc($results)) {

		$v_row_result = $row_result['day_l'];
		if($row_result['nb'] != '') {
			$arr_grfs[$v_row_result] = $row_result['nb'];
		}
		else {
			$arr_grfs[$v_row_result] = 0;
		}
	}
}

else {

	$DB->dataSeek($resultd, 0);
	while ($row_result = $DB->fetchAssoc($resultd)) {
	
		$querys = "
		SELECT FROM_UNIXTIME(UNIX_TIMESTAMP(`solvedate`),'%Y-%m-%d') AS day, COUNT(id) AS nb
		FROM glpi_tickets
		WHERE glpi_tickets.is_deleted = '0'
		AND glpi_tickets.solvedate ".$datas."
		AND DATE_FORMAT( solvedate, '%Y-%m-%d' ) = '".$row_result['day']."'
		AND glpi_tickets.solvedate IS NOT NULL
		".$entidade."
		GROUP BY day
		ORDER BY day  ";
		
		$results = $DB->doQuery($querys);
		$row_result2 = $DB->fetchAssoc($results);
	
		$v_row_result = $row_result['day'];
		if(($row_result2['nb'] ?? '') != '') {
			$arr_grfs[$v_row_result] = $row_result2['nb'];
		}
		else {
			$arr_grfs[$v_row_result] = 0;
		}
	}
}

$grfs = array_keys($arr_grfs) ;
$quants = array_values($arr_grfs) ;

$grfs3 = json_encode($grfs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quants2 = json_encode(array_map('intval', $quants), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$solved = array_sum($quants);


// fechados mensais

$arr_grff = array();

if($interval >= "31") {

	$queryf = "
	SELECT DISTINCT DATE_FORMAT( closedate, '%b-%y' ) AS day_l, DATE_FORMAT( closedate, '%y-%m' ) AS day, COUNT(id) AS nb
	FROM glpi_tickets
	WHERE glpi_tickets.closedate ".$datas."
	AND glpi_tickets.status = 6
	".$entidade."
	GROUP BY day
	ORDER BY day ";
	
	$resultf = $DB->doQuery($queryf);
	
	while ($row_result = $DB->fetchAssoc($resultf)) {
	
		$v_row_result = $row_result['day_l'];
		if($row_result['nb'] != '') {
			$arr_grff[$v_row_result] = $row_result['nb'];
		}
		else {
			$arr_grff[$v_row_result] = 0;
		}
	}

}

else {
	
	$DB->dataSeek($resultd, 0);
	while ($row_result = $DB->fetchAssoc($resultd)) {
	
		$queryf = "
		SELECT FROM_UNIXTIME(UNIX_TIMESTAMP(`closedate`),'%Y-%m-%d') AS day, COUNT(id) AS nb
		FROM glpi_tickets
		WHERE glpi_tickets.closedate ".$datas."
		AND DATE_FORMAT( closedate, '%Y-%m-%d' ) = '".$row_result['day']."'
		AND glpi_tickets.closedate IS NOT NULL
		".$entidade."
		GROUP BY day
		ORDER BY day  ";
		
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
}

$grff = array_keys($arr_grff) ;

$quantf = array_values($arr_grff) ;
$quantf2 = json_encode(array_map('intval', $quantf), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$closed = array_sum($quantf);

//satisfaction %
if($interval >= "31") {

	$query_sat =
	"SELECT DISTINCT DATE_FORMAT( glpi_tickets.date, '%b-%Y' ) AS day_l, COUNT( glpi_tickets.id ) AS nb, DATE_FORMAT( glpi_tickets.date, '%y-%m' ) AS day ,
	avg( `glpi_ticketsatisfactions`.satisfaction ) AS media
	FROM glpi_tickets, `glpi_ticketsatisfactions`
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets.id
	".$entidade."
	GROUP BY day
	ORDER BY day";
}

else {
	
	$query_sat =
	"SELECT DISTINCT DATE_FORMAT( glpi_tickets.date, '%b-%d' ) AS day_l, COUNT( glpi_tickets.id ) AS nb, DATE_FORMAT( glpi_tickets.date, '%Y-%m-%d' ) AS day ,
	avg( `glpi_ticketsatisfactions`.satisfaction ) AS media
	FROM glpi_tickets, `glpi_ticketsatisfactions`
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets.id
	".$entidade."
	GROUP BY day
	ORDER BY day";

}

$result_sat = $DB->doQuery($query_sat);


//array with satisfaction average
$arr_grfsat = array();
while ($row_result1 = $DB->fetchAssoc($result_sat))	{
	$v_row_result1 = $row_result1['day_l'];
	$arr_grfsat[$v_row_result1] = round(($row_result1['media']/5)*100,1);
}


$arr_sat = array_merge($arr_month, $arr_grfsat);

$grfsat = array_keys($arr_sat) ;
$quantsat = array_values($arr_sat);

$grfsat3 = json_encode($grfsat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantsat2 = json_encode(array_map('floatval', $quantsat), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$satisf = round(array_sum($quantsat),0);

$titleJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$openedNameJson = json_encode(__('Opened','dashboard') . ' (' . $opened . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$solvedNameJson = json_encode(__('Solved','dashboard') . ' (' . $solved . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$lateNameJson = json_encode(__('Late','dashboard') . ' (' . $late . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$closedNameJson = json_encode(__('Closed','dashboard') . ' (' . $closed . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$satisfactionNameJson = json_encode(__('Satisfaction','dashboard') . ' (' . $satisf . ')', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$hasSat = (array_sum($quantsat) != 0) ? 'true' : 'false';

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var opened = __OPENED__;
	var solved = __SOLVED__;
	var late = __LATE__;
	var closed = __CLOSED__;
	var satisfaction = __SATISFACTION__;
	var chartTitle = __TITLE__;
	var openedName = __OPENED_NAME__;
	var solvedName = __SOLVED_NAME__;
	var lateName = __LATE_NAME__;
	var closedName = __CLOSED_NAME__;
	var satisfactionName = __SATISFACTION_NAME__;
	var hasSat = __HAS_SAT__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var series = [
		{
			name: openedName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: opened
		},
		{
			name: solvedName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: solved
		},
		{
			name: lateName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: late
		},
		{
			name: closedName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: closed
		}
	];

	var legendData = [openedName, solvedName, lateName, closedName];
	var yAxis = [
		{
			type: 'value',
			min: 0,
			minInterval: 1,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		}
	];

	if (hasSat) {
		series.unshift({
			name: satisfactionName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			yAxisIndex: 1,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			label: {
				show: true,
				formatter: function (params) {
					return Math.round(params.value) + ' %';
				},
				color: themeColor('--dashboard-text', '#252b36')
			},
			data: satisfaction
		});
		legendData.unshift(satisfactionName);
		yAxis.push({
			type: 'value',
			min: 0,
			max: 100,
			position: 'right',
			axisLabel: {
				formatter: '{value} %',
				color: themeColor('--dashboard-muted', '#687385')
			}
		});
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
			bottom: 0,
			left: 'center',
			data: legendData,
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		grid: {
			left: 16,
			right: hasSat ? 50 : 30,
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
		yAxis: yAxis,
		series: series
	}, {
		height: 460
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $grfm3, $script);
$script = str_replace('__OPENED__', $quantm2, $script);
$script = str_replace('__SOLVED__', $quants2, $script);
$script = str_replace('__LATE__', $quanta2, $script);
$script = str_replace('__CLOSED__', $quantf2, $script);
$script = str_replace('__SATISFACTION__', $quantsat2, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__OPENED_NAME__', $openedNameJson, $script);
$script = str_replace('__SOLVED_NAME__', $solvedNameJson, $script);
$script = str_replace('__LATE_NAME__', $lateNameJson, $script);
$script = str_replace('__CLOSED_NAME__', $closedNameJson, $script);
$script = str_replace('__SATISFACTION_NAME__', $satisfactionNameJson, $script);
$script = str_replace('__HAS_SAT__', $hasSat, $script);

echo $script;

		?>
