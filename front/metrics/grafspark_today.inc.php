<?php
require_once __DIR__ . '/../inc/auth_gate.php';

$todayLabels = json_encode(array_values($grfd), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var labels = " . $todayLabels . ";
	var data = [" . $quantd2 . "];
	var lineColor = (typeof metric !== 'undefined') ? metric : '#f2f2f2';

	var large;

	if (data.length < 2) {
		large = 1;
	}
	else {
		large = (data[data.length - 1] / data[data.length - 2]);
	}

	if (large > 1) {
		var up = Math.round((large - 1) * 100 * 10) / 10;
		$('.large-2').html(up + '%');
		$('.large-2').addClass('m-green');
		$('.daily').addClass('m-green');
		$('#arrow-2').addClass('arrow-up');
	}

	if (large < 1) {
		var down = Math.round((1 - large) * 100 * 10) / 10;
		$('.large-2').html(down + '%');
		$('.large-2').removeClass('m-green');
		$('.daily').removeClass('m-green');
		$('#arrow-2').removeClass('arrow-up');
		$('.large-2').addClass('m-red');
		$('.daily').addClass('m-red');
		$('#arrow-2').addClass('arrow-down');
	}

	if (large == 1) {
		$('.large-2').html('0%');
		$('.large-2').addClass('m-white');
		$('.change-2').addClass('m-white');
	}

	var \$chart = \$('#spark-2-chart');
	var \$spark = \$chart.parent();
	var \$line = \$spark.parent();
	var \$block = \$line.parent();
	var \$content = \$block.parent();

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

		var chart = window.dashboardChart('spark-2-chart', sparkOptions, { height: height });
		if (chart) {
			chart.resize();
		}
	}

	renderSpark();

	$(window).on('resize', renderSpark);

});

</script>";

?>