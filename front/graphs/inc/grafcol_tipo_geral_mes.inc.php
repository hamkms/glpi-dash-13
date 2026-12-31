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

//incidents
if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$querya = "
	SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day
	";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$querya = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%d') as day_l,  COUNT(id) as nb, DATE_FORMAT(date, '%Y-%m-%d') as day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day  ";
}
// all months
$months = $DB->doQuery($querya);


$arr_grfa = array();

while ($row_result = $DB->fetchAssoc($months))
	{
	if($interval >= "31") {

		$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
		$querya2 = "
		SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day, count(id) AS nb
		FROM glpi_tickets
		WHERE is_deleted = 0
		AND type = 1
		AND glpi_tickets.date ".$datas."
		AND DATE_FORMAT( date, '%b-%y' ) = '".$row_result['day_l']."'
		".$entidade."
		GROUP BY day
		ORDER BY day";
		}
	else {

		$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
		$querya2 = "
		SELECT DISTINCT DATE_FORMAT(date, '%b-%d') AS day_l,  COUNT(id) AS nb, DATE_FORMAT(date, '%Y-%m-%d') AS day
		FROM glpi_tickets
		WHERE is_deleted = 0
		AND type = 1
		AND glpi_tickets.date ".$datas."
		AND DATE_FORMAT( date, '%b-%d' ) = '".$row_result['day_l']."'
		".$entidade."
		GROUP BY day
		ORDER BY day";
		}

$months2 = $DB->doQuery($querya2);
$row_result2 = $DB->fetchAssoc($months2);

	$v_row_result = $row_result['day_l'];
		if(($row_result2['nb'] ?? '') != '') {
		$arr_grfa[$v_row_result] = $row_result2['nb'];
		}
	else {
		$arr_grfa[$v_row_result] = 0;
		}

	}

$grfa = array_keys($arr_grfa) ;
$quanta = array_values($arr_grfa) ;

$grfa3 = json_encode($grfa, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quanta2 = json_encode(array_map('intval', $quanta), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);


// requests

if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$querys = "
	SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day
	";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$querys = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%d') as day_l,  COUNT(id) as nb, DATE_FORMAT(date, '%Y-%m-%d') as day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day  ";
}

$months = $DB->doQuery($querys);

$arr_grfs = array();

while ($row_result = $DB->fetchAssoc($months))
	{
	if($interval >= "31") {

		$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
		$querys2 = "
		SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day, COUNT(id) AS nb
		FROM glpi_tickets
		WHERE is_deleted = 0
		AND type = 2
		AND glpi_tickets.date ".$datas."
		AND DATE_FORMAT( date, '%b-%y' ) = '".$row_result['day_l']."'
		".$entidade."
		GROUP BY day
		ORDER BY day";
		}
	else {

		$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
		$querys2 = "
		SELECT DISTINCT DATE_FORMAT(date, '%b-%d') AS day_l, DATE_FORMAT(date, '%Y-%m-%d') AS day, COUNT(id) AS nb
		FROM glpi_tickets
		WHERE is_deleted = 0
		AND type = 2
		AND glpi_tickets.date ".$datas."
		AND DATE_FORMAT( date, '%b-%d' ) = '".$row_result['day_l']."'
		".$entidade."
		GROUP BY day
		ORDER BY day";
		}

$months2 = $DB->doQuery($querys2);
$row_result2 = $DB->fetchAssoc($months2);

	$v_row_result = $row_result['day_l'];
		if(($row_result2['nb'] ?? '') != '') {
		$arr_grfs[$v_row_result] = $row_result2['nb'];
		}
	else {
		$arr_grfs[$v_row_result] = 0;
		}

	}

$grfs = array_keys($arr_grfs) ;
$quants = array_values($arr_grfs) ;

$grfs3 = json_encode($grfs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quants2 = json_encode(array_map('intval', $quants), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

// problems
if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$queryp = "
	SELECT DISTINCT DATE_FORMAT( date, '%b-%y' ) AS day_l, DATE_FORMAT( date, '%y-%m' ) AS day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day
	";
}

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$queryp = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%d') as day_l,  COUNT(id) as nb, DATE_FORMAT(date, '%Y-%m-%d') as day
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY day
	ORDER BY day  ";
}

$months = $DB->doQuery($queryp);

$arr_grfp = array();

while ($row_result = $DB->fetchAssoc($months))
	{
	if($interval >= "31") {

		$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
		$queryp2 = "
		SELECT DISTINCT DATE_FORMAT(date, '%b-%y') AS day_l, DATE_FORMAT(date, '%y-%m') AS day, COUNT(id) AS nb
		FROM glpi_problems
		WHERE is_deleted = 0
		AND glpi_problems.date ".$datas."
		AND DATE_FORMAT( date, '%b-%y' ) = '".$row_result['day_l']."'
		".$problem."
		GROUP BY day
		ORDER BY day  ";
		}
	else {

		$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";
		$queryp2 = "
		SELECT DISTINCT DATE_FORMAT(date, '%b-%d') AS day_l, DATE_FORMAT(date, '%Y-%m-%d') AS day, COUNT(id) AS nb
		FROM glpi_problems
		WHERE is_deleted = 0
		AND glpi_problems.date ".$datas."
		AND DATE_FORMAT( date, '%b-%d' ) = '".$row_result['day_l']."'
		".$problem."
		GROUP BY day
		ORDER BY day  ";
		}

$months2 = $DB->doQuery($queryp2);
$row_result2 = $DB->fetchAssoc($months2);

	$v_row_result = $row_result['day_l'];
		if(($row_result2['nb'] ?? '') != '') {
		$arr_grfp[$v_row_result] = $row_result2['nb'];
		}
	else {
		$arr_grfp[$v_row_result] = 0;
		}
	}

$grfp = array_keys($arr_grfp) ;
$quantp = array_values($arr_grfp) ;

$grfp3 = json_encode($grfp, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantp2 = json_encode(array_map('intval', $quantp), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$titleJson = json_encode(__('Tickets','dashboard') . ' ' . __('by Type','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$yAxisTitleJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$incidentNameJson = json_encode(__('Incident'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$requestNameJson = json_encode(__('Request'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$problemNameJson = json_encode(__('Problem'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var incidents = __INCIDENTS__;
	var requests = __REQUESTS__;
	var problems = __PROBLEMS__;
	var chartTitle = __TITLE__;
	var yAxisTitle = __Y_AXIS_TITLE__;
	var incidentName = __INCIDENT_NAME__;
	var requestName = __REQUEST_NAME__;
	var problemName = __PROBLEM_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf_tipo', {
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
			data: [incidentName, requestName, problemName],
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		grid: {
			left: 16,
			right: 30,
			top: 64,
			bottom: 40,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: categories,
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		yAxis: {
			type: 'value',
			min: 0,
			name: yAxisTitle,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: [{
			name: incidentName,
			type: 'bar',
			stack: 'total',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: incidents
		}, {
			name: requestName,
			type: 'bar',
			stack: 'total',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: requests
		}, {
			name: problemName,
			type: 'bar',
			stack: 'total',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: problems
		}]
	}, {
		height: 450
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $grfp3, $script);
$script = str_replace('__INCIDENTS__', $quanta2, $script);
$script = str_replace('__REQUESTS__', $quants2, $script);
$script = str_replace('__PROBLEMS__', $quantp2, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__Y_AXIS_TITLE__', $yAxisTitleJson, $script);
$script = str_replace('__INCIDENT_NAME__', $incidentNameJson, $script);
$script = str_replace('__REQUEST_NAME__', $requestNameJson, $script);
$script = str_replace('__PROBLEM_NAME__', $problemNameJson, $script);

echo $script;

 		?>
