<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';
global $DB;

$query = "
SELECT glpi_itilcategories.completename AS cat_name, COUNT(glpi_tickets.id) AS cat_tick
FROM glpi_tickets, glpi_itilcategories
WHERE glpi_tickets.is_deleted = 0
AND glpi_itilcategories.id = glpi_tickets.itilcategories_id
" . dashboard_year_between("glpi_tickets.date", $arr_years) . "
" . $entidade . "
GROUP BY glpi_itilcategories.id
ORDER BY cat_tick DESC
LIMIT 10";

$result = $DB->doQuery($query);

$categories = array();
$counts = array();
while ($row = $DB->fetchAssoc($result)) {
	$categories[] = $row['cat_name'];
	$counts[] = (int) $row['cat_tick'];
}

$categoriesJson = json_encode($categories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$countsJson = json_encode($counts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$seriesNameJson = json_encode(__('Tickets', 'dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var categories = __CATEGORIES__;
	var counts = __DATA__;
	var seriesName = __SERIES_NAME__;

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('grafcat', {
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
			right: 32,
			top: 16,
			bottom: 16,
			containLabel: true
		},
		xAxis: {
			type: 'value',
			min: 0,
			minInterval: 1,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		yAxis: {
			type: 'category',
			data: categories,
			inverse: true,
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		series: [{
			name: seriesName,
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 32,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			label: {
				show: true,
				position: 'right',
				color: themeColor('--dashboard-text', '#252b36')
			},
			data: counts
		}]
	});
});

</script>
HTML;

$script = str_replace('__CATEGORIES__', $categoriesJson, $script);
$script = str_replace('__DATA__', $countsJson, $script);
$script = str_replace('__SERIES_NAME__', $seriesNameJson, $script);

echo $script;