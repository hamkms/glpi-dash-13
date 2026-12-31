<?php
require_once __DIR__ . '/../inc/auth_gate.php';

// RAG status column for "Tickets by Type" (Request / Incident / Problem).
// ECharts port of the legacy ControlFrag R.A.G chart, rendered as a single
// 100% stacked column: one bar split into segments proportional to the ticket
// count, colored green / amber / red (the .m-green / .m-amber / .m-red palette
// from controlfrog.css) so the red-amber-green status semantics stay intact.
// Data ($types / $rag_labels) is prepared by metrics*.inc.php exactly as
// initRag() consumed it.

$ragColors = array('#66ce39', '#e89640', '#f23c25');

$ragValues = array_map('intval', explode(',', (string) $types));
$ragNames = array_map('trim', explode(',', (string) $rag_labels));
$ragTotal = array_sum($ragValues);

$ragSeries = array();
for ($i = 0; $i < count($ragValues); $i++) {
	$ragSeries[] = array(
		'name' => isset($ragNames[$i]) ? $ragNames[$i] : '',
		'value' => $ragValues[$i]
	);
}
$ragSeriesJson = json_encode($ragSeries, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

echo "
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var ragTotal = 0;
	var ragRaw = " . $ragSeriesJson . ";
	for (var r = 0; r < ragRaw.length; r++) {
		ragTotal += ragRaw[r].value;
	}

	var ragColors = ['#66ce39', '#e89640', '#f23c25'];
	var ragSeries = [];
	var ragLegendData = [];
	var ragValueByName = {};
	for (var i = 0; i < ragRaw.length; i++) {
		var pct = ragTotal > 0 ? Math.round(ragRaw[i].value / ragTotal * 1000) / 10 : 0;
		ragLegendData.push(ragRaw[i].name);
		ragValueByName[ragRaw[i].name] = ragRaw[i].value;
		ragSeries.push({
			name: ragRaw[i].name,
			type: 'bar',
			stack: 'total',
			barWidth: '22%',
			data: [pct],
			itemStyle: {
				color: ragColors[i % ragColors.length]
			},
			label: {
				show: pct > 0,
				position: 'inside',
				color: '#ffffff',
				fontWeight: 'bold',
				formatter: function (p) {
					return p.value + '%';
				}
			}
		});
	}
	// The first series stacks at the bottom of the column while the legend
	// lists series top-down, so stack in reverse: the column then reads
	// top-down in the same order as the legend.
	ragSeries.reverse();

	window.dashboardChart('cf-rag-1', {
		title: {
			text: ''
		},
		tooltip: {
			trigger: 'item',
			formatter: function (p) {
				var raw = ragValueByName[p.seriesName] !== undefined ? ragValueByName[p.seriesName] : 0;
				return p.seriesName + ': <b>' + raw + '</b> (' + p.value + '%)';
			}
		},
		grid: {
			left: 20,
			right: 20,
			top: 20,
			bottom: 30,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: [''],
			axisLabel: { show: false },
			axisLine: { show: false },
			axisTick: { show: false }
		},
		yAxis: {
			type: 'value',
			max: 100,
			axisLabel: { show: false },
			splitLine: { show: false },
			axisLine: { show: false },
			axisTick: { show: false }
		},
		series: ragSeries,
		legend: {
			show: ragRaw.length > 1,
			selectedMode: false,
			orient: 'vertical',
			left: 0,
			top: 'middle',
			data: ragLegendData,
			textStyle: {
				color: '#A0A0A0',
				fontSize: 12
			}
		}
	}, { height: 200 });

});

</script>";