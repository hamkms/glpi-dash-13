<?php

// RAG status bars for "Tickets by Type" (Request / Incident / Problem).
// ECharts port of the legacy ControlFrag R.A.G chart: one horizontal bar per
// type, length proportional to the ticket count, colored green / amber / red
// (the .m-green / .m-amber / .m-red palette from controlfrog.css) so the
// red-amber-green status semantics stay intact. Data ($types / $rag_labels)
// is prepared by metrics*.inc.php exactly as initRag() consumed it.

$ragColors = array('#66ce39', '#e89640', '#f23c25');

$ragValues = array_map('intval', explode(',', (string) $types));
$ragNames = array_map('trim', explode(',', (string) $rag_labels));
$ragTotal = array_sum($ragValues);

$ragChart = array();
for ($i = 0; $i < count($ragValues); $i++) {
	$ragChart[] = array(
		'name' => isset($ragNames[$i]) ? $ragNames[$i] : '',
		'value' => $ragValues[$i],
		'percent' => $ragTotal > 0 ? round($ragValues[$i] / $ragTotal * 100, 1) : 0,
		'itemStyle' => array('color' => $ragColors[$i % count($ragColors)])
	);
}
$ragNamesJson = json_encode(array_column($ragChart, 'name'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$ragChartJson = json_encode($ragChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	window.dashboardChart('cf-rag-1', {
		title: {
			text: ''
		},
		tooltip: {
			trigger: 'item',
			formatter: function (p) {
				return p.name + ': <b>' + p.value + '</b> (' + p.data.percent + '%)';
			}
		},
		grid: {
			left: 10,
			right: 45,
			top: 10,
			bottom: 10,
			containLabel: true
		},
		xAxis: {
			type: 'value',
			max: 'dataMax',
			axisLabel: { show: false },
			splitLine: { show: false },
			axisLine: { show: false },
			axisTick: { show: false }
		},
		yAxis: {
			type: 'category',
			data: " . $ragNamesJson . ",
			inverse: true,
			axisLabel: {
				color: '#A0A0A0',
				fontSize: 13
			},
			axisLine: { show: false },
			axisTick: { show: false }
		},
		series: [{
			name: '".__('Tickets','dashboard')."',
			type: 'bar',
			data: " . $ragChartJson . ",
			barWidth: '55%',
			label: {
				show: true,
				position: 'right',
				color: '#A0A0A0',
				fontSize: 13
			},
			emphasis: {
				itemStyle: {
					shadowBlur: 10,
					shadowOffsetX: 0,
					shadowColor: 'rgba(0, 0, 0, 0.5)'
				}
			}
		}],
		legend: {
			show: false
		}
	}, { height: 200 });

});

</script>";