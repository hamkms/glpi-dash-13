<?php
require_once __DIR__ . '/../../../inc/auth_gate.php';

$month_keys = array('01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12');

$evolution_series = array();

for ($i = 0; $i < $conta_y; $i++) {

	$year = (int) $arr_years[$i];

	$query_m = "
	SELECT DISTINCT DATE_FORMAT( date, '%Y' ) AS year, COUNT( id ) AS nb, DATE_FORMAT( date, '%m' ) AS month
	FROM glpi_tickets
	WHERE glpi_tickets.is_deleted = '0'
	AND DATE_FORMAT( date, '%Y' ) = " . $year . "
	" . $entidade . "
	GROUP BY month
	ORDER BY month";

	$resultm = $DB->doQuery($query_m);

	$counts = array_fill_keys($month_keys, 0);

	while ($row_m = $DB->fetchAssoc($resultm)) {
		$month_key = (string) $row_m['month'];
		if (isset($counts[$month_key])) {
			$counts[$month_key] = (int) $row_m['nb'];
		}
	}

	$year_values = array();
	foreach ($month_keys as $month_key) {
		$year_values[] = $counts[$month_key];
	}

	$evolution_series[] = array(
		'name' => (string) $arr_years[$i],
		'data' => $year_values
	);
}

$evolutionJson = json_encode($evolution_series, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$month_labels = array(
	__('January', 'dashboard'),
	__('February', 'dashboard'),
	__('March', 'dashboard'),
	__('April', 'dashboard'),
	__('May', 'dashboard'),
	__('June', 'dashboard'),
	__('July', 'dashboard'),
	__('August', 'dashboard'),
	__('September', 'dashboard'),
	__('October', 'dashboard'),
	__('November', 'dashboard'),
	__('December', 'dashboard')
);

$monthLabelsJson = json_encode($month_labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

$evolutionScript = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var evolutionSeries = __EVOLUTION_DATA__;
	var monthLabels = __MONTH_LABELS__;
	var choiceContainer = $('#choices');

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	function selectedYears() {
		var selected = [];
		if (!choiceContainer.length) {
			$.each(evolutionSeries, function (index, item) {
				selected.push(item.name);
			});
			return selected;
		}
		choiceContainer.find('input:checked').each(function () {
			var key = $(this).attr('name');
			if (key) {
				selected.push(key);
			}
		});
		return selected;
	}

	function buildOption() {
		var selected = selectedYears();
		var series = [];
		var legendData = [];

		$.each(evolutionSeries, function (index, item) {
			if ($.inArray(item.name, selected) === -1) {
				return;
			}
			legendData.push(item.name);
			series.push({
				name: item.name,
				type: 'line',
				symbol: 'circle',
				symbolSize: 5,
				lineStyle: {
					width: 2
				},
				areaStyle: {
					opacity: 0.22
				},
				emphasis: {
					focus: 'series'
				},
				data: item.data
			});
		});

		return {
			tooltip: {
				trigger: 'axis',
				axisPointer: {
					type: 'cross',
					label: {
						backgroundColor: '#6a7985'
					}
				},
				backgroundColor: '#ffffff',
				borderColor: themeColor('--dashboard-border', '#dce1e7'),
				textStyle: {
					color: themeColor('--dashboard-text', '#252b36')
				}
			},
			legend: {
				data: legendData,
				top: 6,
				textStyle: {
					color: themeColor('--dashboard-text', '#252b36')
				}
			},
			grid: {
				left: 16,
				right: 24,
				top: 44,
				bottom: 12,
				containLabel: true
			},
			xAxis: {
				type: 'category',
				boundaryGap: false,
				data: monthLabels
			},
			yAxis: {
				type: 'value',
				min: 0,
				minInterval: 1
			},
			series: series
		};
	}

	function renderEvolution() {
		return window.dashboardChart('graflinhas1', buildOption());
	}

	if (choiceContainer.length && !choiceContainer.children().length) {
		$.each(evolutionSeries, function (index, item) {
			var label = $('<label class="dashboard-year-filter"></label>');
			$('<input type="checkbox">')
				.attr('name', item.name)
				.attr('id', 'id' + item.name)
				.prop('checked', true)
				.on('click', renderEvolution)
				.appendTo(label);
			label.append(document.createTextNode(' ' + item.name)).appendTo(choiceContainer);
			choiceContainer.append(document.createTextNode('\u00a0\u00a0'));
		});
	}

	var evolutionChart = renderEvolution();

	if (evolutionChart) {
		evolutionChart.on('legendselectchanged', function (event) {
			choiceContainer.find('input').each(function () {
				var name = $(this).attr('name');
				if (Object.prototype.hasOwnProperty.call(event.selected, name)) {
					$(this).prop('checked', event.selected[name] !== false);
				}
			});
		});
	}
});

</script>
HTML;

$evolutionScript = str_replace('__EVOLUTION_DATA__', $evolutionJson, $evolutionScript);
$evolutionScript = str_replace('__MONTH_LABELS__', $monthLabelsJson, $evolutionScript);

echo $evolutionScript;