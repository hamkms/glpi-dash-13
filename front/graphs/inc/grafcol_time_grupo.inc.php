<?php
require_once __DIR__ . '/../../inc/auth_gate.php';
global $DB;

if($data_ini == $data_fin) {
	$datas = "LIKE '".$data_ini."%'";	
}	

else {
	$datas = "BETWEEN '".$data_ini." 00:00:00' AND '".$data_fin." 23:59:59'";	
}

$query_grp = "
SELECT ggt.groups_id AS gid, count( ggt.tickets_id ) AS quant
FROM glpi_groups_tickets ggt, glpi_tickets gt
WHERE ggt.type = 2
AND gt.is_deleted = 0
AND gt.closedate IS NOT NULL
AND ggt.tickets_id = gt.id
AND gt.solvedate ".$datas."
AND gt.entities_id = ".$id_ent."
GROUP BY ggt.groups_id
ORDER BY quant DESC
LIMIT 0, 20 ";

$result_grp = $DB->doQuery($query_grp);

$arr_grft2 = array();

while ($row = $DB->fetchAssoc($result_grp)) {
	
	//tickets by type
 	$query2 = "
 	SELECT gg.completename AS gname, sum( gt.solve_delay_stat) AS time
 	FROM glpi_groups_tickets ggt, glpi_tickets gt, glpi_groups gg
 	WHERE ggt.groups_id = ".$row['gid']."
 	AND ggt.type = 2
 	AND ggt.groups_id = gg.id
	AND gt.is_deleted = 0
	AND closedate IS NOT NULL
	AND gt.id = ggt.tickets_id ";
	
	$result2 = $DB->doQuery($query2);
	
	$row_result = $DB->fetchAssoc($result2);		
		 			
		$v_row_result = $row_result['gname'];
		$arr_grft2[$v_row_result] =  round($row_result['time'], 3);		
		
	$grft2 = array_keys($arr_grft2);	
	$quantt2 = array_values($arr_grft2);
			 		
}
	$conta = count($arr_grft2);

 	$seriesData = array();
 	for($i = 0; $i < $conta; $i++) {
 		$hours = round(($quantt2[$i] ?? 0) / 3600);
 		if($hours > 0) {
 			$seriesData[] = array(
 				'name' => $grft2[$i],
 				'value' => (int) $hours
 			);
 		}
 	}

	$seriesJson = json_encode($seriesData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$titleJson = json_encode(__('Time spent by requester group','dashboard'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$xAxisTitleJson = json_encode(_n('Group','Groups',2), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$yAxisTitleJson = json_encode(_n('Hour','Hours',2), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

	$script = <<<'HTML'
<script type='text/javascript'>

$(function () {

	if (!window.dashboardChart) {
		return;
	}

	var seriesData = __SERIES_DATA__;
	var chartTitle = __TITLE__;
	var xAxisTitle = __X_AXIS_TITLE__;
	var yAxisTitle = __Y_AXIS_TITLE__;

	var categories = [];
	var values = [];

	$.each(seriesData, function (index, item) {
		categories.push(item.name);
		values.push(item.value);
	});

	function themeColor(name, fallback) {
		var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
		value = value ? value.replace(/^\s+|\s+$/g, '') : '';
		return value || fallback;
	}

	window.dashboardChart('graf_time1', {
		title: {
			text: chartTitle
		},
		tooltip: {
			trigger: 'axis',
			axisPointer: {
				type: 'shadow'
			}
		},
		grid: {
			left: 16,
			right: 30,
			top: 64,
			bottom: 40,
			containLabel: true
		},
		xAxis: {
			type: 'category',
			data: categories,
			name: xAxisTitle,
			axisLabel: {
				color: themeColor('--dashboard-text', '#252b36')
			}
		},
		yAxis: {
			type: 'value',
			min: 0,
			name: yAxisTitle,
			axisLabel: {
				color: themeColor('--dashboard-muted', '#687385')
			}
		},
		series: [{
			type: 'bar',
			colorBy: 'data',
			barMaxWidth: 56,
			itemStyle: {
				borderColor: '#fff',
				borderWidth: 1
			},
			data: values
		}]
	}, {
		height: 450
	});
});

</script>
HTML;

	$script = str_replace('__SERIES_DATA__', $seriesJson, $script);
	$script = str_replace('__TITLE__', $titleJson, $script);
	$script = str_replace('__X_AXIS_TITLE__', $xAxisTitleJson, $script);
	$script = str_replace('__Y_AXIS_TITLE__', $yAxisTitleJson, $script);

	echo $script;
	 
 		?>
