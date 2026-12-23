<?php

$gaugeVal = (float) $gauge_val;

echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart || typeof gaugeBarColor === 'undefined' || typeof gaugeTrackColor === 'undefined' || typeof gaugePointerColor === 'undefined') {
		return;
	}

	var val = " . $gaugeVal . ";

	window.dashboardChart('cf-gauge-1', {
		series: [{
			type: 'gauge',
			radius: '90%',
			center: ['50%', '58%'],
			startAngle: 180,
			endAngle: 0,
			min: 0,
			max: 100,
			progress: {
				show: true,
				width: 16,
				itemStyle: {
					color: gaugeBarColor
				}
			},
			axisLine: {
				roundCap: false,
				lineStyle: {
					width: 16,
					color: [[1, gaugeTrackColor]]
				}
			},
			splitLine: {
				show: false
			},
			axisTick: {
				show: false
			},
			axisLabel: {
				show: false
			},
			pointer: {
				show: true,
				length: '60%',
				width: 4,
				itemStyle: {
					color: gaugePointerColor
				}
			},
			anchor: {
				show: true,
				showAbove: false,
				size: 10,
				itemStyle: {
					color: gaugePointerColor
				}
			},
			detail: {
				show: false
			},
			title: {
				show: false
			},
			data: [{
				value: val
			}]
		}]
	});

	$('#cf-gauge-1-m').text(val);
	$('#cf-gauge-1 .val-min .metric-small').text(0);
	$('#cf-gauge-1 .val-max .metric-small').text(100);

});

</script>";

?>