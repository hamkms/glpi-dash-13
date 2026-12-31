<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

$datai_s = date("Y-m-d");  //hoje
$dataf_s = date('Y-m-d', strtotime('-6 days'));

$datai_q = date('Y-m-d', strtotime('-6 days'));
$dataf_q = date('Y-m-d', strtotime('-14 days'));

$datai_m = date('Y-m-d', strtotime('-15 days'));
$dataf_m = date('Y-m-d', strtotime('-29 days'));

$datai_m1 = date('Y-m-d', strtotime('-30 days'));
$dataf_m1 = date('Y-m-d', strtotime('-59 days'));

$datai_m2 = date('Y-m-d', strtotime('-60 days'));
$dataf_m2 = date('Y-m-d', strtotime('-365 days'));


//semana
$sql_s = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(glpi_tickets.id) as conta
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets.date BETWEEN '" . $dataf_s ." 00:00:00' AND '".$datai_s." 23:59:59'
". $entidade_age ."
AND status NOT IN ('5','6') ";

$query_s = $DB->doQuery($sql_s);

$week = $DB->result($query_s,0,'conta');

//quinzena
$sql_q = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(glpi_tickets.id) as conta
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets.date BETWEEN '" . $dataf_q ." 00:00:00' AND '".$datai_q." 23:59:59'
". $entidade_age ."
AND status NOT IN ('5','6') ";

$query_q = $DB->doQuery($sql_q);

$quinz = $DB->result($query_q,0,'conta');


//mes
$sql_m = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(glpi_tickets.id) as conta
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets.date BETWEEN '" . $dataf_m ." 00:00:00' AND '".$datai_m." 23:59:59'
". $entidade_age ."
AND status NOT IN ('5','6') ";

$query_m = $DB->doQuery($sql_m);

$month = $DB->result($query_m,0,'conta');


// > 30 e <60
$sql_m1 = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(glpi_tickets.id) as conta
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets.date BETWEEN '" . $dataf_m1 ." 00:00:00' AND '".$datai_m1." 23:59:59'
". $entidade_age ."
AND status NOT IN ('5','6') ";

$query_m1 = $DB->doQuery($sql_m1);

$month1 = $DB->result($query_m1,0,'conta');


// > 60 AND 
//AND glpi_tickets.date < '" . $dataf_m2 ." 00:00:00' 

$sql_m2 = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(glpi_tickets.id) as conta
FROM glpi_tickets, glpi_tickets_users
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets_users.type = 2
AND glpi_tickets_users.tickets_id = glpi_tickets.id
AND glpi_tickets_users.users_id = ".$id_tec."
AND glpi_tickets.date BETWEEN '" . $dataf_m2 ." 00:00:00' AND '".$datai_m2." 23:59:59'
". $entidade_age ."
AND status NOT IN ('5','6') ";

$query_m2 = $DB->doQuery($sql_m2);

$month2 = $DB->result($query_m2,0,'conta');


$ageData = array($week, $quinz, $month, $month1, $month2);

$titleJson = json_encode(__('Open Tickets Age','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Tickets','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$xAxisTitleJson = json_encode(__('days','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$ageDataJson = json_encode(array_map('intval', $ageData), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var ageData = __AGE_DATA__;
	var chartTitle = __TITLE__;
	var seriesName = __SERIES_NAME__;
	var xAxisTitle = __X_AXIS_TITLE__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf_time', {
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
			bottom: 40,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: ['1-7', '7-15', '15-30', '> 30', '> 60'],
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			},
			name: xAxisTitle,
			nameLocation: 'middle',
			nameGap: 30
		},
		yAxis: {
			type: 'value',
			min: 0,
			minInterval: 1,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: [{
			type: 'bar',
			name: seriesName,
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
			data: ageData
		}]
	}, {
		height: 450
	});
});

</script>
HTML;

$script = str_replace('__AGE_DATA__', $ageDataJson, $script);
$script = str_replace('__TITLE__', $titleJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);
$script = str_replace('__X_AXIS_TITLE__', $xAxisTitleJson, $script);

echo $script;

?>
