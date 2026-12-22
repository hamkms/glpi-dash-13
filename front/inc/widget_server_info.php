<?php
require_once __DIR__ . '/auth_gate.php';

global $DB, $userID;

$query_info = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'info' AND users_id = " . (int) $userID;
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
		<div id="server_mem_gauge" class="server-info-gauge" style="height:120px;"></div>
		<div id="server_disk_gauge" class="server-info-gauge" style="height:120px;"></div>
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
        return {
            series: [{
                type: 'gauge',
                min: 0,
                max: 100,
                startAngle: 90,
                endAngle: -270,
                radius: '92%',
                center: ['50%', '50%'],
                pointer: { show: false },
                progress: { show: true, overlap: false, roundCap: true, width: 10 },
                axisLine: { lineStyle: { width: 10 } },
                splitLine: { show: false },
                axisTick: { show: false },
                axisLabel: { show: false },
                title: {
                    offsetCenter: [0, '38%'],
                    fontSize: 12,
                    color: themeColor('--dashboard-muted', '#687385')
                },
                detail: {
                    offsetCenter: [0, '-8%'],
                    fontSize: 20,
                    fontWeight: 600,
                    color: themeColor('--dashboard-text', '#252b36'),
                    formatter: '{value}%'
                },
                data: [data]
            }]
        };
    }
    window.dashboardChart('server_mem_gauge', serverGaugeOption(<?php echo $memDataJson; ?>));
    window.dashboardChart('server_disk_gauge', serverGaugeOption(<?php echo $diskDataJson; ?>));
});
</script>
<?php
}
?>
