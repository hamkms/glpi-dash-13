<?php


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


//REQUESTS
//semana
$sql_s = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 2
AND glpi_tickets.date BETWEEN '" . $dataf_s ." 00:00:00' AND '".$datai_s." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_s = $DB->doQuery($sql_s);

$week = $DB->result($query_s,0,'conta');

//quinzena
$sql_q = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 2
AND glpi_tickets.date BETWEEN '" . $dataf_q ." 00:00:00' AND '".$datai_q." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_q = $DB->doQuery($sql_q);

$quinz = $DB->result($query_q,0,'conta');

//mes
$sql_m = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 2
AND glpi_tickets.date BETWEEN '" . $dataf_m ." 00:00:00' AND '".$datai_m." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_m = $DB->doQuery($sql_m);

$month = $DB->result($query_m,0,'conta');

// > 30 e <60
$sql_m1 = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 2
AND glpi_tickets.date BETWEEN '" . $dataf_m1 ." 00:00:00' AND '".$datai_m1." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_m1 = $DB->doQuery($sql_m1);

$month1 = $DB->result($query_m1,0,'conta');

// > 60
$sql_m2 = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 2
AND glpi_tickets.date BETWEEN '" . $dataf_m2 ." 00:00:00' AND '".$datai_m2." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_m2 = $DB->doQuery($sql_m2);

$month2 = $DB->result($query_m2,0,'conta');

//INCIDENTS
//semana
$sql_si = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 1
AND glpi_tickets.date BETWEEN '" . $dataf_s ." 00:00:00' AND '".$datai_s." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_si = $DB->doQuery($sql_si);

$weeki = $DB->result($query_si,0,'conta');

//quinzena
$sql_qi = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 1
AND glpi_tickets.date BETWEEN '" . $dataf_q ." 00:00:00' AND '".$datai_q." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_qi = $DB->doQuery($sql_qi);

$quinzi = $DB->result($query_qi,0,'conta');

//mes
$sql_mi = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 1
AND glpi_tickets.date BETWEEN '" . $dataf_m ." 00:00:00' AND '".$datai_m." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_mi = $DB->doQuery($sql_mi);

$monthi = $DB->result($query_mi,0,'conta');

// > 30 e <60
$sql_m1i = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 1
AND glpi_tickets.date BETWEEN '" . $dataf_m1 ." 00:00:00' AND '".$datai_m1." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_m1i = $DB->doQuery($sql_m1i);

$month1i = $DB->result($query_m1i,0,'conta');


// > 60
$sql_m2i = "
SELECT DATE_FORMAT(date, '%b-%d') as data, COUNT(id) as conta
FROM glpi_tickets
WHERE glpi_tickets.is_deleted = 0
AND glpi_tickets.type = 1
AND glpi_tickets.date BETWEEN '" . $dataf_m2 ." 00:00:00' AND '".$datai_m2." 23:59:59'
AND DATE_FORMAT( date, '%Y' ) IN (".$years.")  
". $entidade ."
AND status NOT IN (5,6) ";

$query_m2i = $DB->doQuery($sql_m2i);

$month2i = $DB->result($query_m2i,0,'conta');


$requestNameJson = json_encode(__('Request'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$incidentNameJson = json_encode(__('Incident'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$daysNameJson = json_encode(__('days','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var buckets = ['1-7', '7-15', '15-30', '> 30', '> 60'];
	var bucketDates = [
		{ from: '__DATE_S__', to: '__DATEI_S__' },
		{ from: '__DATE_Q__', to: '__DATEI_Q__' },
		{ from: '__DATE_M__', to: '__DATEI_M__' },
		{ from: '__DATE_M1__', to: '__DATEI_M1__' },
		{ from: '__DATE_M2__', to: '__DATEI_M2__' }
	];
	var reportBase = 'reports/rel_data.php?con=1&stat=open';
	var seriesDefs = [
		{ name: __REQUEST_NAME__, counts: [__WEEK__, __QUINZ__, __MONTH__, __MONTH1__, __MONTH2__] },
		{ name: __INCIDENT_NAME__, counts: [__WEEKI__, __QUINZI__, __MONTHI__, __MONTH1I__, __MONTH2I__] }
	];

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var series = [];

	$.each(seriesDefs, function (index, def) {
		var data = [];
		$.each(def.counts, function (i, count) {
			var url = reportBase + '&date1=' + encodeURIComponent(bucketDates[i].from)
				+ '&date2=' + encodeURIComponent(bucketDates[i].to);
			data.push({
				value: parseInt(count, 10) || 0,
				url: url
			});
		});
		series.push({
			name: def.name,
			type: 'bar',
			stack: 'total',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			emphasis: {
				itemStyle: {
					shadowBlur: 6,
					shadowColor: 'rgba(0, 0, 0, 0.25)'
				}
			},
			data: data
		});
	});

	var chart = window.dashboardChart('graf9', {
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		legend: {
			top: 4,
			left: 'center',
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		grid: {
			left: 16,
			right: 16,
			top: 44,
			bottom: 12,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: buckets,
			name: __DAYS_NAME__,
			nameLocation: 'middle',
			nameGap: 26,
			nameTextStyle: {
				color: themeColor('--dashboard-muted', '#687385')
			},
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		yAxis: {
			type: 'value',
			min: 0,
			minInterval: 1,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: series
	});

	if (chart) {
		chart.on('click', function (params) {
			if (params && params.data && params.data.url) {
				location.href = params.data.url;
			}
		});
	}
});

</script>
HTML;

$script = str_replace('__DATE_S__', $dataf_s, $script);
$script = str_replace('__DATEI_S__', $datai_s, $script);
$script = str_replace('__DATE_Q__', $dataf_q, $script);
$script = str_replace('__DATEI_Q__', $datai_q, $script);
$script = str_replace('__DATE_M__', $dataf_m, $script);
$script = str_replace('__DATEI_M__', $datai_m, $script);
$script = str_replace('__DATE_M1__', $dataf_m1, $script);
$script = str_replace('__DATEI_M1__', $datai_m1, $script);
$script = str_replace('__DATE_M2__', $dataf_m2, $script);
$script = str_replace('__DATEI_M2__', $datai_m2, $script);
$script = str_replace('__REQUEST_NAME__', $requestNameJson, $script);
$script = str_replace('__INCIDENT_NAME__', $incidentNameJson, $script);
$script = str_replace('__DAYS_NAME__', $daysNameJson, $script);
$script = str_replace('__WEEK__', (int) $week, $script);
$script = str_replace('__QUINZ__', (int) $quinz, $script);
$script = str_replace('__MONTH__', (int) $month, $script);
$script = str_replace('__MONTH1__', (int) $month1, $script);
$script = str_replace('__MONTH2__', (int) $month2, $script);
$script = str_replace('__WEEKI__', (int) $weeki, $script);
$script = str_replace('__QUINZI__', (int) $quinzi, $script);
$script = str_replace('__MONTHI__', (int) $monthi, $script);
$script = str_replace('__MONTH1I__', (int) $month1i, $script);
$script = str_replace('__MONTH2I__', (int) $month2i, $script);

echo $script;