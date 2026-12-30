<?php
require_once __DIR__ . '/auth_gate.php';

global $DB;

$query_info = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'info' AND users_id = " . (int) $_SESSION['glpiID'];
$result_info = $DB->doQuery($query_info);
	$showServerInfo = $result_info ? $DB->result($result_info, 0, 'value') : null;

if (($showServerInfo == 1 || $showServerInfo === '' || $showServerInfo === null) && is_file('/etc/hosts')) {
	$gaugeTitlem = '';
	$gaugeUmem = 0;
	$gaugeTitled = '';
	$gaugeUdisk = 0;

	ob_start();
	include __DIR__ . '/../sh/issue.php';
	$osInfo = trim(ob_get_clean());

	ob_start();
	include __DIR__ . '/../sh/uptime.php';
	$uptimeInfo = trim(ob_get_clean());

	ob_start();
	include __DIR__ . '/../sh/mem.php';
	ob_end_clean();
	$gaugeTitlem = (string) ($titlem ?? 'Memory');
	$gaugeUmem = (float) ($umem ?? 0);

	ob_start();
	include __DIR__ . '/../sh/df.php';
	ob_end_clean();
	$gaugeTitled = (string) ($titled ?? 'Disk');
	$gaugeUdisk = (float) ($udisk ?? 0);

	$memDataJson = json_encode(
		array('name' => (string) $gaugeTitlem, 'value' => (float) $gaugeUmem),
		JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
	);
	$diskDataJson = json_encode(
		array('name' => (string) $gaugeTitled, 'value' => (float) $gaugeUdisk),
		JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
	);
?>
<div class="col-sm-6 col-md-6">
<div id="server_info" class="widget widget-table action-table striped card1">
	<div class="widget-header wblue">
		<h3><i class="fa fa-info-circle" aria-hidden="true"></i> <?php echo __('Server Info', 'dashboard'); ?></h3>
		<button type="button" class="fa fa-times hide-widget" aria-label="<?php echo __('Close'); ?>"></button>
	</div>
	<div class="widget-content server-info-content">
		<ul class="list-unstyled list-info-sidebar">
			<li class="data-row"><span class="data-name">OS:</span><span class="data-value"><?php echo htmlspecialchars($osInfo, ENT_QUOTES, 'UTF-8'); ?></span></li>
			<li class="data-row"><span class="data-name">UP:</span><span class="data-value"><?php echo htmlspecialchars($uptimeInfo, ENT_QUOTES, 'UTF-8'); ?></span></li>
		</ul>
		<div class="server-info-gauges">
			<div id="server_mem_gauge" class="server-info-gauge" style="height:160px;"></div>
			<div id="server_disk_gauge" class="server-info-gauge" style="height:160px;"></div>
		</div>
	</div>
</div>
<script>
$(function () {
    if (!window.dashboardChart) {
        return;
    }
    function themeColor(name, fallback) {
        var value = window.getComputedStyle(document.documentElement).getPropertyValue(name);
        value = value ? value.replace(/^\s+|\s+$/g, '') : '';
        return value || fallback;
    }
    function serverGaugeOption(data) {
        var accent = themeColor('--dashboard-theme-chart-2', '#2f5d9b');
        var muted = themeColor('--dashboard-muted', '#687385');
        var textColor = themeColor('--dashboard-text', '#252b36');
        return {
            series: [
                {
                    type: 'gauge',
                    center: ['50%', '68%'],
                    radius: '88%',
                    startAngle: 200,
                    endAngle: -20,
                    min: 0,
                    max: 100,
                    splitNumber: 5,
                    itemStyle: {
                        color: accent
                    },
                    progress: {
                        show: true,
                        width: 12
                    },
                    pointer: {
                        show: false
                    },
                    axisLine: {
                        lineStyle: {
                            width: 12,
                            color: [[1, themeColor('--dashboard-border', '#dce1e7')]]
                        }
                    },
                    axisTick: {
                        distance: -18,
                        splitNumber: 4,
                        length: 3,
                        lineStyle: {
                            width: 1,
                            color: muted
                        }
                    },
                    splitLine: {
                        distance: -20,
                        length: 4,
                        lineStyle: {
                            width: 2,
                            color: muted
                        }
                    },
                    axisLabel: {
                        distance: -8,
                        color: muted,
                        fontSize: 10
                    },
                    anchor: {
                        show: false
                    },
                    title: {
                        show: true,
                        offsetCenter: [0, '30%'],
                        fontSize: 12,
                        color: muted
                    },
                    detail: {
                        valueAnimation: true,
                        offsetCenter: [0, '-5%'],
                        fontSize: 24,
                        fontWeight: 'bolder',
                        formatter: '{value}%',
                        color: textColor
                    },
                    data: [data]
                },
                {
                    type: 'gauge',
                    center: ['50%', '68%'],
                    radius: '88%',
                    startAngle: 200,
                    endAngle: -20,
                    min: 0,
                    max: 100,
                    itemStyle: {
                        color: accent
                    },
                    progress: {
                        show: true,
                        width: 3
                    },
                    pointer: {
                        show: false
                    },
                    axisLine: {
                        show: false
                    },
                    axisTick: {
                        show: false
                    },
                    splitLine: {
                        show: false
                    },
                    axisLabel: {
                        show: false
                    },
                    anchor: {
                        show: false
                    },
                    title: {
                        show: false
                    },
                    detail: {
                        show: false
                    },
                    data: [data]
                }
            ]
        };
    }
    window.dashboardChart('server_mem_gauge', serverGaugeOption(<?php echo $memDataJson; ?>));
    window.dashboardChart('server_disk_gauge', serverGaugeOption(<?php echo $diskDataJson; ?>));
});
</script>
</div>
<?php
}
?>
