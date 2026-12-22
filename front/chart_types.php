<?php
require_once __DIR__ . '/inc/sanitize_settings.php';

Session::checkLoginUser();
Session::checkRight("profile", READ);
?>
<html>
<head>
<title>GLPI - <?php echo __('Chart types preview','dashboard'); ?></title>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="robots" content="noindex,nofollow" />

<link rel="icon" href="img/dash.ico" type="image/x-icon" />
<link rel="shortcut icon" href="img/dash.ico" type="image/x-icon" />
<link href="css/styles.css" rel="stylesheet" type="text/css" />
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" />
<link href="css/font-awesome.css" rel="stylesheet" type="text/css" />

<script src="js/highcharts.js"></script>
<script src="js/echarts.min.js"></script>
<script src="js/dashboard-echarts.js"></script>

<?php echo '<link rel="stylesheet" type="text/css" href="css/style-' . dashboard_allowed_theme($_SESSION['style'] ?? '') . '">'; ?>
<?php echo '<script src="js/themes/' . dashboard_allowed_chart_theme($_SESSION['charts_colors'] ?? '') . '"></script>'; ?>

<style>
.chart-types-page { margin: 20px; }
.chart-types-page h1 { font-size: 22px; margin: 0 0 6px; }
.chart-types-page .subtitle { color: #666; margin-bottom: 14px; font-size: 13px; }
.chart-types-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 16px;
}
@media (max-width: 1200px) { .chart-types-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 700px) { .chart-types-grid { grid-template-columns: 1fr; } }
.chart-types-cell {
	background: #fff;
	border: 1px solid #ddd;
	border-radius: 4px;
	padding: 10px;
}
.chart-types-cell .cell-title { font-weight: bold; font-size: 14px; margin-bottom: 2px; }
.chart-types-cell .cell-sub { color: #888; font-size: 11px; margin-bottom: 8px; }
.chart-types-cell .chart-box { width: 100%; height: 300px; }
.chart-types-actions { margin-bottom: 16px; }
</style>
</head>

<body style="background-color:#e5e5e5;">
<div class="chart-types-page">
	<h1><?php echo __('Chart types preview','dashboard'); ?></h1>
	<div class="subtitle">
		<?php echo __('Random data for choosing chart types for the dashboard.','dashboard'); ?>
	</div>
	<div class="chart-types-actions">
		<button type="button" class="btn btn-default" id="btn-regenerate">
			<i class="fa fa-refresh"></i> <?php echo __('Regenerate data','dashboard'); ?>
		</button>
	</div>

	<div class="chart-types-grid" id="chart-types-grid"></div>
</div>

<?php
$chartTypeSpecs = array(
	array('id' => 'pie', 'title' => 'Pie', 'sub' => __('Simple pie chart', 'dashboard'), 'type' => 'pie'),
	array('id' => 'donut', 'title' => 'Donut', 'sub' => __('Pie chart with hole', 'dashboard'), 'type' => 'donut'),
	array('id' => 'stackedBar', 'title' => 'Stacked bar', 'sub' => __('Stacked columns', 'dashboard'), 'type' => 'stackedBar'),
	array('id' => 'column', 'title' => 'Column', 'sub' => __('Vertical columns', 'dashboard'), 'type' => 'column'),
	array('id' => 'horizontalBar', 'title' => 'Horizontal bar', 'sub' => __('Horizontal bars', 'dashboard'), 'type' => 'horizontalBar'),
	array('id' => 'line', 'title' => 'Line', 'sub' => __('Line chart', 'dashboard'), 'type' => 'line'),
	array('id' => 'area', 'title' => 'Area', 'sub' => __('Area chart', 'dashboard'), 'type' => 'area'),
	array('id' => 'stackedArea', 'title' => 'Stacked area', 'sub' => __('Stacked areas', 'dashboard'), 'type' => 'stackedArea'),
	array('id' => 'scatter', 'title' => 'Scatter', 'sub' => __('Scatter plot', 'dashboard'), 'type' => 'scatter'),
	array('id' => 'gauge', 'title' => 'Gauge', 'sub' => __('Gauge chart', 'dashboard'), 'type' => 'gauge'),
	array('id' => 'gaugeSemi', 'title' => 'Gauge (semicircle)', 'sub' => __('Half-circle gauge', 'dashboard'), 'type' => 'gaugeSemi'),
	array('id' => 'gaugeProgress', 'title' => 'Gauge (progress)', 'sub' => __('Progress ring gauge', 'dashboard'), 'type' => 'gaugeProgress'),
	array('id' => 'gaugeRanges', 'title' => 'Gauge (zones)', 'sub' => __('Gauge with colored zones', 'dashboard'), 'type' => 'gaugeRanges'),
	array('id' => 'gaugeMulti', 'title' => 'Gauge (multi-ring)', 'sub' => __('Concentric progress rings', 'dashboard'), 'type' => 'gaugeMulti'),
		array('id' => 'gaugeTemperature', 'title' => 'Temperature gauge', 'sub' => __('Temperature gauge with double ring', 'dashboard'), 'type' => 'gaugeTemperature'),
		array('id' => 'gaugeTempDial', 'title' => 'Temperature gauge (dial)', 'sub' => __('Dial gauge with temperature zones', 'dashboard'), 'type' => 'gaugeTempDial'),
	array('id' => 'radar', 'title' => 'Radar', 'sub' => __('Radar chart', 'dashboard'), 'type' => 'radar'),
	array('id' => 'funnel', 'title' => 'Funnel', 'sub' => __('Funnel chart', 'dashboard'), 'type' => 'funnel'),
	array('id' => 'treemap', 'title' => 'Treemap', 'sub' => __('Treemap', 'dashboard'), 'type' => 'treemap'),
	array('id' => 'heatmap', 'title' => 'Heatmap', 'sub' => __('Heatmap', 'dashboard'), 'type' => 'heatmap'),
	array('id' => 'sparkline', 'title' => 'Sparkline', 'sub' => __('Compact line', 'dashboard'), 'type' => 'sparkline'),
	array('id' => 'candlestick', 'title' => 'Candlestick', 'sub' => __('Candlestick chart', 'dashboard'), 'type' => 'candlestick')
);
$assetNames = array(
	'Alpha', 'Bravo', 'Charlie', 'Delta', 'Echo', 'Foxtrot', 'Golf', 'Hotel',
	'India', 'Juliett', 'Kilo', 'Lima', 'Mike', 'November', 'Oscar', 'Papa'
);
?>
<script>
(function () {
	'use strict';

	var chartTypes = <?php echo json_encode($chartTypeSpecs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

	var names = <?php echo json_encode($assetNames, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

	function randInt(min, max) {
		return Math.floor(Math.random() * (max - min + 1)) + min;
	}

	function makeCategories(count) {
		var result = [];
		for (var i = 0; i < count; i++) {
			result.push(names[i % names.length]);
		}
		return result;
	}

	function makeData(count, min, max) {
		var result = [];
		for (var i = 0; i < count; i++) {
			result.push(randInt(min, max));
		}
		return result;
	}

	function buildOption(spec) {
		var categories = makeCategories(8);
		var data = makeData(8, 10, 100);
		var base = {
			tooltip: { trigger: 'item' },
			series: []
		};

		switch (spec.type) {
			case 'pie':
				base.series = [{
					type: 'pie',
					radius: '60%',
					data: categories.map(function (name, i) { return { name: name, value: data[i] }; })
				}];
				break;

			case 'donut':
				base.series = [{
					type: 'pie',
					radius: ['40%', '60%'],
					data: categories.map(function (name, i) { return { name: name, value: data[i] }; })
				}];
				break;

			case 'column':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'value' };
				base.series = [{ type: 'bar', data: data }];
				break;

			case 'stackedBar':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'value' };
				base.legend = { data: ['S1', 'S2', 'S3'] };
				base.series = [
					{ name: 'S1', type: 'bar', stack: 'total', data: makeData(8, 10, 50) },
					{ name: 'S2', type: 'bar', stack: 'total', data: makeData(8, 10, 50) },
					{ name: 'S3', type: 'bar', stack: 'total', data: makeData(8, 10, 50) }
				];
				break;

			case 'horizontalBar':
				base.xAxis = { type: 'value' };
				base.yAxis = { type: 'category', data: categories };
				base.series = [{ type: 'bar', data: data }];
				break;

			case 'line':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'value' };
				base.series = [{ type: 'line', data: data }];
				break;

			case 'area':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'value' };
				base.series = [{ type: 'line', areaStyle: {}, data: data }];
				break;

			case 'stackedArea':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'value' };
				base.legend = { data: ['S1', 'S2', 'S3'] };
				base.series = [
					{ name: 'S1', type: 'line', areaStyle: {}, stack: 'total', data: makeData(8, 10, 50) },
					{ name: 'S2', type: 'line', areaStyle: {}, stack: 'total', data: makeData(8, 10, 50) },
					{ name: 'S3', type: 'line', areaStyle: {}, stack: 'total', data: makeData(8, 10, 50) }
				];
				break;

			case 'scatter':
				base.xAxis = { type: 'value' };
				base.yAxis = { type: 'value' };
				base.series = [{
					type: 'scatter',
					data: Array.from({ length: 30 }, function () { return [randInt(0, 100), randInt(0, 100)]; })
				}];
				break;

			case 'gauge':
				base.series = [{
					type: 'gauge',
					data: [{ value: randInt(20, 80) }]
				}];
				break;

			case 'gaugeSemi':
				base.series = [{
					type: 'gauge',
					startAngle: 180,
					endAngle: 0,
					data: [{ value: randInt(20, 80) }]
				}];
				break;

			case 'gaugeProgress':
				base.series = [{
					type: 'gauge',
					startAngle: 90,
					endAngle: -270,
					pointer: { show: false },
					progress: {
						show: true,
						overlap: false,
						roundCap: true,
						width: 14
					},
					axisLine: {
						lineStyle: { width: 14 }
					},
					splitLine: { distance: -14, length: 14, lineStyle: { width: 2, color: '#fff' } },
					axisTick: { splitNumber: 2, distance: -14, splitNumber: 0, lineStyle: { width: 1, color: '#fff' } },
					detail: {
						offsetCenter: ['0%', '0%'],
						fontSize: 20,
						formatter: '{value}%'
					},
					data: [{ value: randInt(20, 80) }]
				}];
				break;

			case 'gaugeRanges':
				base.series = [{
					type: 'gauge',
					min: 0,
					max: 100,
					axisLine: {
						lineStyle: {
							width: 18,
							color: [
								[0.3, '#ee6666'],
								[0.7, '#fac858'],
								[1, '#91cc75']
							]
						}
					},
					data: [{ value: randInt(10, 95) }]
				}];
				break;

			case 'gaugeMulti':
				base.series = [
					{
						type: 'gauge',
						radius: '90%',
						startAngle: 90,
						endAngle: -270,
						pointer: { show: false },
						progress: { show: true, width: 10, roundCap: true },
						axisLine: { lineStyle: { width: 10 } },
						splitLine: { show: false },
						axisTick: { show: false },
						axisLabel: { show: false },
						detail: { show: false },
						data: [{ value: randInt(40, 95) }]
					},
					{
						type: 'gauge',
						radius: '68%',
						startAngle: 90,
						endAngle: -270,
						pointer: { show: false },
						progress: { show: true, width: 10, roundCap: true },
						axisLine: { lineStyle: { width: 10 } },
						splitLine: { show: false },
						axisTick: { show: false },
						axisLabel: { show: false },
						detail: { show: false },
						data: [{ value: randInt(25, 80) }]
					},
					{
						type: 'gauge',
						radius: '46%',
						startAngle: 90,
						endAngle: -270,
						pointer: { show: false },
						progress: { show: true, width: 10, roundCap: true },
						axisLine: { lineStyle: { width: 10 } },
						splitLine: { show: false },
						axisTick: { show: false },
						axisLabel: { show: false },
						detail: { show: false },
						data: [{ value: randInt(10, 60) }]
					}
				];
				break;

			case 'gaugeTemperature':
				var temp = randInt(-20, 45);
				var minT = -30, maxT = 50;
				var ticks = [-30, -10, 10, 30, 50];
				base.xAxis = { type: 'value', min: 0, max: 1, show: false };
				base.yAxis = { type: 'value', min: 0, max: 1, show: false };
				base.grid = { left: 'center', right: 70, top: 60, bottom: 40 };
				base.series = [{
					type: 'custom',
					renderItem: function (params, api) {
						var v = api.value(1);
						var norm = (v - minT) / (maxT - minT);
						var cx = api.coord([0.5, 0])[0];
						var yTop = api.coord([0, 1])[1];
						var yBot = api.coord([0, 0])[1];
						var h = yBot - yTop;
						var tubeW = 26;
						var bulbR = 20;
						var fillH = Math.max(0, Math.min(h, h * norm));
						var color = v < 0 ? '#5470c6' : (v > 30 ? '#ee6666' : '#91cc75');
						var children = [
							{
								type: 'rect',
								shape: { x: cx - tubeW / 2, y: yTop - bulbR, width: tubeW, height: h + bulbR },
								r: [tubeW / 2, tubeW / 2, 4, 4],
								style: { fill: '#f2f2f2', stroke: '#aaaaaa', lineWidth: 1 }
							},
							{
								type: 'rect',
								shape: { x: cx - tubeW / 2 + 5, y: yBot - fillH, width: tubeW - 10, height: fillH },
								style: { fill: color }
							},
							{
								type: 'circle',
								shape: { cx: cx, cy: yBot, r: bulbR },
								style: { fill: color, stroke: '#aaaaaa', lineWidth: 1 }
							},
							{
								type: 'text',
								style: {
									text: v + '°',
									x: cx,
									y: yTop - bulbR - 26,
									textAlign: 'center',
									textVerticalAlign: 'middle',
									fill: '#333333',
									font: 'bold 14px sans-serif'
								}
							}
						];
						for (var ti = 0; ti < ticks.length; ti++) {
							var tv = ticks[ti];
							var ty = yBot - ((tv - minT) / (maxT - minT)) * h;
							children.push({
								type: 'line',
								shape: { x1: cx + tubeW / 2 + 2, y1: ty, x2: cx + tubeW / 2 + 10, y2: ty },
								style: { stroke: '#888888', lineWidth: 1 }
							});
							children.push({
								type: 'text',
								style: {
									text: String(tv),
									x: cx + tubeW / 2 + 14,
									y: ty,
									textVerticalAlign: 'middle',
									fill: '#666666',
									font: '11px sans-serif'
								}
							});
						}
						return { type: 'group', children: children };
					},
					data: [[1, temp]]
				}];
				break;

			case 'gaugeTempDial':
				base.series = [{
					type: 'gauge',
					min: 0,
					max: 100,
					splitNumber: 5,
					axisLine: {
						lineStyle: {
							width: 16,
							color: [
								[0.35, '#5ab1ef'],
								[0.65, '#91cc75'],
								[0.85, '#fac858'],
								[1, '#ee6666']
							]
						}
					},
					pointer: {
						width: 6,
						length: '60%',
						itemStyle: { color: 'auto' }
					},
					axisTick: { distance: -16, length: 4, lineStyle: { width: 1, color: '#fff' } },
					splitLine: { distance: -16, length: 16, lineStyle: { width: 2, color: '#fff' } },
					axisLabel: { distance: 22, fontSize: 11 },
					detail: {
						offsetCenter: [0, '32%'],
						fontSize: 18,
						formatter: function (value) { return value.toFixed(1) + ' \u00B0C'; }
					},
					data: [{ value: randInt(100, 950) / 10 }]
				}];
				break;

			case 'radar':
				base.radar = {
					indicator: categories.slice(0, 6).map(function (name) { return { name: name, max: 100 }; })
				};
				base.series = [{
					type: 'radar',
					data: [{ value: makeData(6, 20, 100), name: 'Series 1' }]
				}];
				break;

			case 'funnel':
				base.series = [{
					type: 'funnel',
					data: categories.map(function (name, i) { return { name: name, value: data[i] }; })
				}];
				break;

			case 'treemap':
				base.series = [{
					type: 'treemap',
					data: categories.map(function (name, i) { return { name: name, value: data[i] }; })
				}];
				break;

			case 'heatmap':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'category', data: makeCategories(6) };
				base.visualMap = { min: 0, max: 100, calculable: true, right: 10, top: 'middle' };
				base.grid = { right: 60 };
				base.series = [{
					type: 'heatmap',
					data: Array.from({ length: 48 }, function (_, i) {
						return [i % 8, Math.floor(i / 8), randInt(0, 100)];
					})
				}];
				break;

			case 'sparkline':
				base.xAxis = { type: 'category', data: categories, show: false, boundaryGap: false };
				base.yAxis = { type: 'value', show: false };
				base.grid = { left: 8, right: 8, top: 8, bottom: 8 };
				base.series = [{ type: 'line', symbol: 'none', smooth: true, data: data }];
				break;

			case 'candlestick':
				base.xAxis = { type: 'category', data: categories };
				base.yAxis = { type: 'value' };
				base.series = [{
					type: 'candlestick',
					data: Array.from({ length: 8 }, function () {
						var open = randInt(20, 80);
						var close = randInt(20, 80);
						var low = Math.min(open, close) - randInt(0, 10);
						var high = Math.max(open, close) + randInt(0, 10);
						return [open, close, low, high];
					})
				}];
				break;
		}

		return base;
	}

	function buildGrid() {
		var grid = document.getElementById('chart-types-grid');
		chartTypes.forEach(function (spec) {
			var cell = document.createElement('div');
			cell.className = 'chart-types-cell';

			var title = document.createElement('div');
			title.className = 'cell-title';
			title.textContent = spec.title;
			cell.appendChild(title);

			var sub = document.createElement('div');
			sub.className = 'cell-sub';
			sub.textContent = spec.sub;
			cell.appendChild(sub);

			var box = document.createElement('div');
			box.className = 'chart-box';
			box.id = 'chart-' + spec.id;
			cell.appendChild(box);

			grid.appendChild(cell);
		});
	}

	function renderCharts() {
		chartTypes.forEach(function (spec) {
			var option = buildOption(spec);
			window.dashboardChart('chart-' + spec.id, option);
		});
	}

	document.getElementById('btn-regenerate').addEventListener('click', renderCharts);

	buildGrid();
	renderCharts();
})();
</script>

</body>
</html>