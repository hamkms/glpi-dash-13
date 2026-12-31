<?php
require_once __DIR__ . '/../inc/auth_gate.php';

$totalLabels = json_encode(array_values($grfm), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$totalData = json_encode(array_map('intval', array_values($quantm)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var labels = " . $totalLabels . ";
	var data = " . $totalData . ";
	var lineColor = (typeof metric !== 'undefined') ? metric : '#f2f2f2';

	var \$chart = \$('#spark-1-chart');
	var \$spark = \$chart.parent();
	var \$line = \$spark.parent();
	var \$block = \$line.parent();
	var \$content = \$block.parent();

	// Side effects (were in controlfrog.js createSparkline), scoped to this panel
	var sum = 0;
	$.each(data, function () { sum += parseFloat(this) || 0; });
	$('.total', \$block).html(sum);
	$('.sparkline-value .metric-small', \$block).html(data[data.length - 1]);

	var large;

	if (data.length < 2) {
		large = 1;
	}
	else {
		large = (data[data.length - 1] / data[data.length - 2]);
	}

	if (large > 1) {
		var up = Math.round((large - 1) * 100 * 10) / 10;
		$('.large', \$block).html(up + '%');
		$('.large', \$block).removeClass('m-red m-white').addClass('m-green');
		$('.change', \$block).removeClass('m-red m-white').addClass('m-green');
		\$('#arrow').removeClass('arrow-down').addClass('arrow-up');
	}

	if (large < 1) {
		var down = Math.round((1 - large) * 100 * 10) / 10;
		$('.large', \$block).html(down + '%');
		$('.large', \$block).removeClass('m-green m-white').addClass('m-red');
		$('.change', \$block).removeClass('m-green m-white').addClass('m-red');
		\$('#arrow').removeClass('arrow-up').addClass('arrow-down');
	}

	if (large == 1) {
		$('.large', \$block).html('0%');
		$('.large', \$block).removeClass('m-green m-red').addClass('m-white');
		$('.change', \$block).removeClass('m-green m-red').addClass('m-white');
		\$('#arrow').removeClass('arrow-up arrow-down');
	}

	function renderSpark() {
		var sparkOptions = {
			grid: {
				left: 4,
				right: 4,
				top: 6,
				bottom: 4
			},
			xAxis: {
				type: 'category',
				data: labels,
				show: false
			},
			yAxis: {
				type: 'value',
				show: false
			},
			tooltip: {
				trigger: 'axis',
				formatter: function (params) {
					var p = params[0];
					return p.name + ': <b>' + p.value + '</b>';
				}
			},
			series: [{
				type: 'line',
				data: data,
				symbol: 'none',
				lineStyle: {
					width: 1.5,
					color: lineColor
				},
				areaStyle: {
					opacity: 0
				},
				animationDuration: 600
			}]
		};

		var height = Math.round(\$content.outerHeight() - 35 - \$block.find('.cf-svmc').first().height());
		if (!(height >= 40)) {
			height = 40;
		}

		var width = Math.floor(\$block.width() - \$block.find('.sparkline-value').width() - 20);
		if (width > 0) {
			\$spark.css('width', width + 'px');
		}

		var chart = window.dashboardChart('spark-1-chart', sparkOptions, { height: height });
		if (chart) {
			chart.resize();
		}
	}

	renderSpark();

	$(window).on('resize', renderSpark);

});

</script>";

?>