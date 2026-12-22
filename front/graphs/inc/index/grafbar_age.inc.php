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

$buckets = array(
	'1-7',
	'7-15',
	'15-30',
	'> 30',
	'> 60'
);
$bucketDates = array(
	array('from' => $dataf_s, 'to' => $datai_s),
	array('from' => $dataf_q, 'to' => $datai_q),
	array('from' => $dataf_m, 'to' => $datai_m),
	array('from' => $dataf_m1, 'to' => $datai_m1),
	array('from' => $dataf_m2, 'to' => $datai_m2)
);
$requestCounts = array($week, $quinz, $month, $month1, $month2);
$incidentCounts = array($weeki, $quinzi, $monthi, $month1i, $month2i);

$seriesJson = array();
foreach (array($requestNameJson => $requestCounts, $incidentNameJson => $incidentCounts) as $name => $counts) {
	$points = array();
	foreach ($buckets as $i => $bucket) {
		$url = 'reports/rel_data.php?con=1&stat=open&date1=' . urlencode($bucketDates[$i]['from'])
			. '&date2=' . urlencode($bucketDates[$i]['to']);
		$points[] = array(
			'name' => $bucket,
			'value' => (int) $counts[$i],
			'url' => $url
		);
	}
	$seriesJson[] = array(
		'name' => $name,
		'data' => $points
	);
}
$seriesDataJson = json_encode($seriesJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var seriesData = __SERIES_DATA__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	var series = [];

	$.each(seriesData, function (index, def) {
		series.push({
			name: def.name,
			type: 'pie',
			radius: ['40%', '70%'],
			center: ['50%', '58%'],
			avoidLabelOverlap: false,
			itemStyle: {
				borderRadius: 10,
				borderColor: '#fff',
				borderWidth: 2
			},
			label: {
				show: false,
				position: 'center',
				formatter: '{bucket|{b}}\n{count|{c}}',
				rich: {
					bucket: {
						fontSize: 12,
						color: themeColor('--dashboard-muted', '#687385'),
						lineHeight: 16,
						align: 'center'
					},
					count: {
						fontSize: 32,
						fontWeight: 'bold',
						color: themeColor('--dashboard-text', '#252b36'),
						lineHeight: 38,
						align: 'center'
					}
				}
			},
			emphasis: {
				label: {
					show: true
				}
			},
			labelLine: {
				show: false
			},
			data: def.data
		});
	});

	var chart = window.dashboardChart('graf9', {
		tooltip: {
			trigger: 'item'
		},
		legend: {
			top: '4%',
			left: 'center',
			textStyle: {
				color: themeColor('--dashboard-text', '#252b36')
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

$script = str_replace('__SERIES_DATA__', $seriesDataJson, $script);

echo $script;