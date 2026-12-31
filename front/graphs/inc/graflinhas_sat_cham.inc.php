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


// if exists satisfaction
$query_if = "
SELECT COUNT(id) AS id
FROM glpi_ticketsatisfactions ";

$result_if = $DB->doQuery($query_if);
$sat_if = $DB->fetchAssoc($result_if);


if($sat_if['id'] != 0) {


if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	//chamados mensais
	$querym = "
	SELECT DISTINCT   DATE_FORMAT(date, '%b-%y') as month_l,  COUNT(id) as nb, DATE_FORMAT(date, '%y-%m') as month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY month
	ORDER BY month ";

	$resultm = $DB->doQuery($querym);

	$contador = $DB->numrows($resultm);

	$arr_grfm = array();
	while ($row_result = $DB->fetchAssoc($resultm)){
		$v_row_result = $row_result['month_l'];
		$arr_grfm[$v_row_result] = $row_result['nb'];
	}

}

else {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$querym = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%d') as month_l, COUNT(id) as nb, DATE_FORMAT(date, '%y-%m-%d') as month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY month
	ORDER BY month ";

	$resultm = $DB->doQuery($querym);

	$contador = $DB->numrows($resultm);

	$arr_grfm = array();
	while ($row_result = $DB->fetchAssoc($resultm)){
		$v_row_result = $row_result['month'];
		$arr_grfm[$v_row_result] = $row_result['nb'];
	}

}

$grfm = array_keys($arr_grfm) ;
$quantm = array_values($arr_grfm) ;

$grfm3 = json_encode($grfm, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantm2 = json_encode(array_map('intval', $quantm), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$status = "('5','6')"	;

//array to compare months
$DB->dataSeek($resultm, 0);

if($interval >= "31") {

	$arr_month = array();

	while ($row_result = $DB->fetchAssoc($resultm))
		{
			$v_row_result = $row_result['month_l'];
			$arr_month[$v_row_result] = 0;
		}
}
else {
	$arr_month = array();

	while ($row_result = $DB->fetchAssoc($resultm))
		{
			$v_row_result = $row_result['month'];
			$arr_month[$v_row_result] = 0;
		}
}


if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	//chamados abertos mensais
	$querya = "
	SELECT DISTINCT   DATE_FORMAT(date, '%b-%y') as month_l,  COUNT(id) as nb, DATE_FORMAT(date, '%y-%m') as month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.status NOT IN ". $status ."
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY month
	ORDER BY month ";

	$resulta = $DB->doQuery($querya);

	$arr_grfa = array();
	while ($row_result = $DB->fetchAssoc($resulta)){
		$v_row_result = $row_result['month_l'];
		$arr_grfa[$v_row_result] = $row_result['nb'];
	}

}

else {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$querya = "
	SELECT DISTINCT DATE_FORMAT(date, '%b-%d') as month_l,  COUNT(id) as nb, DATE_FORMAT(date, '%y-%m-%d') as month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.status NOT IN ". $status ."
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY month
	ORDER BY month ";

	$resulta = $DB->doQuery($querya);

	$arr_grfa = array();
	while ($row_result = $DB->fetchAssoc($resulta)){
		$v_row_result = $row_result['month'];
		$arr_grfa[$v_row_result] = $row_result['nb'];
	}
}

$arr_open = array_merge($arr_month, $arr_grfa);

$grfa = array_keys($arr_open) ;
$quanta = array_values($arr_open) ;

$grfa3 = json_encode($grfa, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quanta2 = json_encode(array_map('intval', $quanta), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);


if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	// fechados mensais
	$queryf = "
	SELECT DISTINCT   DATE_FORMAT(date, '%b-%y') as month_l,  COUNT(id) as nb, DATE_FORMAT(date, '%y-%m') as month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.status IN ". $status ."
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY month
	ORDER BY month ";

	$resultf = $DB->doQuery($queryf);

	$arr_grff = array();
	while ($row_result = $DB->fetchAssoc($resultf)){
		$v_row_result = $row_result['month_l'];
		$arr_grff[$v_row_result] = $row_result['nb'];
	}

}
else {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	// fechados mensais
	$queryf = "
	SELECT DISTINCT   DATE_FORMAT(date, '%b-%y-%d') as month_l,  COUNT(id) as nb, DATE_FORMAT(date, '%y-%m-%d') as month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND glpi_tickets.status IN ". $status ."
	AND glpi_tickets.date ".$datas."
	".$entidade."
	GROUP BY month
	ORDER BY month ";

	$resultf = $DB->doQuery($queryf);

	$arr_grff = array();
	while ($row_result = $DB->fetchAssoc($resultf)) {
		$v_row_result = $row_result['month'];
		$arr_grff[$v_row_result] = $row_result['nb'];
	}

}

$grff = array_keys($arr_grff) ;
$quantf = array_values($arr_grff) ;

$grff3 = json_encode($grff, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantf2 = json_encode(array_map('intval', $quantf), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);



if($interval >= "31") {

	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	//satisfaction %
	$query_sat = "SELECT DISTINCT DATE_FORMAT( glpi_tickets.date, '%b-%y' ) AS month_l, COUNT( glpi_tickets.id ) AS nb, DATE_FORMAT( glpi_tickets.date, '%y-%m' ) AS month ,
	avg( `glpi_ticketsatisfactions`.satisfaction ) AS media
	FROM glpi_tickets, `glpi_ticketsatisfactions`
	WHERE glpi_tickets.is_deleted = '0'
	AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets.id
	AND glpi_tickets.date ".$datas."
	AND glpi_ticketsatisfactions.satisfaction <> 'NULL'
	".$entidade."
	GROUP BY month
	ORDER BY month";

	$result_sat = $DB->doQuery($query_sat);

//array with satisfaction average
$arr_grfsat = array();
while ($row_result1 = $DB->fetchAssoc($result_sat))
	{
		$v_row_result1 = $row_result1['month_l'];
		$arr_grfsat[$v_row_result1] = round(($row_result1['media']/5)*100,1);
	}

}
else {

	//satisfaction %
	//$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";

	$query_sat = "SELECT DISTINCT DATE_FORMAT( glpi_tickets.date, '%b-%y-%d' ) AS month_l, COUNT( glpi_tickets.id ) AS nb, DATE_FORMAT( glpi_tickets.date, '%y-%m-%d' ) AS month,
	avg( `glpi_ticketsatisfactions`.satisfaction ) AS media
	FROM glpi_tickets, `glpi_ticketsatisfactions`
	WHERE glpi_tickets.is_deleted = '0'
	AND `glpi_ticketsatisfactions`.tickets_id = glpi_tickets.id
	AND glpi_tickets.date ".$datas."
	AND glpi_ticketsatisfactions.satisfaction <> 'NULL'
	".$entidade."
	GROUP BY month
	ORDER BY month";

	$result_sat = $DB->doQuery($query_sat);

//array with satisfaction average
$arr_grfsat = array();
while ($row_result1 = $DB->fetchAssoc($result_sat))
	{
		$v_row_result1 = $row_result1['month'];
		$arr_grfsat[$v_row_result1] = round(($row_result1['media']/5)*100,1);
	}
}

$arr_sat = array_merge($arr_month, $arr_grfsat); //$arr_grfsat

$grfsat = array_keys($arr_sat) ;
$quantsat = array_values($arr_sat);

$grfsat3 = json_encode($grfsat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$quantsat2 = json_encode(array_map('floatval', $quantsat), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);


if($contador >= 1) {

	$titleJson = json_encode(__('Satisfaction','dashboard') . ' - ' . __('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$openedNameJson = json_encode(__('Opened','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$closedNameJson = json_encode(__('Closed','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$lateNameJson = json_encode(__('Late','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$satisfactionNameJson = json_encode(__('Satisfaction','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$hasSat = (array_sum($quantsat) != 0) ? 'true' : 'false';

	$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var opened = __OPENED__;
	var closed = __CLOSED__;
	var late = __LATE__;
	var satisfaction = __SATISFACTION__;
	var chartTitle = __TITLE__;
	var openedName = __OPENED_NAME__;
	var closedName = __CLOSED_NAME__;
	var lateName = __LATE_NAME__;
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
			name: closedName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: closed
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
		}
	];

	var legendData = [openedName, closedName, lateName];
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

	window.dashboardChart('graf_sat', {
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
			data: legendData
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
	$script = str_replace('__CLOSED__', $quantf2, $script);
	$script = str_replace('__LATE__', $quanta2, $script);
	$script = str_replace('__SATISFACTION__', $quantsat2, $script);
	$script = str_replace('__TITLE__', $titleJson, $script);
	$script = str_replace('__OPENED_NAME__', $openedNameJson, $script);
	$script = str_replace('__CLOSED_NAME__', $closedNameJson, $script);
	$script = str_replace('__LATE_NAME__', $lateNameJson, $script);
	$script = str_replace('__SATISFACTION_NAME__', $satisfactionNameJson, $script);
	$script = str_replace('__HAS_SAT__', $hasSat, $script);

	echo $script;
}
}

		?>
