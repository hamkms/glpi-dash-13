<?php
require_once __DIR__ . '/auth_gate.php';

global $DB, $userID;

$query_info = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'info' AND users_id = " . (int) $userID;
$result_info = $DB->doQuery($query_info);
	$showServerInfo = $result_info ? $DB->result($result_info, 0, 'value') : null;

if (($showServerInfo == 1 || $showServerInfo === '' || $showServerInfo === null) && is_file('/etc/hosts')) {
	$gaugeUsedmem = 0;
	$gaugeTotalmem = 1;
	$gaugeTitlem = '';
	$gaugeUmem = 0;
	$gaugeUsedd = 0;
	$gaugeTotald = 1;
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
	$gaugeUsedmem = (float) ($usedmem ?? 0);
	$gaugeTotalmem = max(1, (float) ($totalmem ?? 1));
	$gaugeTitlem = (string) ($titlem ?? 'Memory');
	$gaugeUmem = (float) ($umem ?? 0);

	ob_start();
	include __DIR__ . '/../sh/df.php';
	ob_end_clean();
	$gaugeUsedd = (float) ($usedd ?? 0);
	$gaugeTotald = max(1, (float) ($totald ?? 1));
	$gaugeTitled = (string) ($titled ?? 'Disk');
	$gaugeUdisk = (float) ($udisk ?? 0);

	ob_start();
	include __DIR__ . '/../sh/mem.php';
	ob_end_clean();
	$gaugeUsedmem = (float) ($usedmem ?? 0);
	$gaugeTotalmem = max(1, (float) ($totalmem ?? 1));
	$gaugeTitlem = (string) ($titlem ?? 'Memory');
	$gaugeUmem = (float) ($umem ?? 0);

	ob_start();
	include __DIR__ . '/../sh/df.php';
	ob_end_clean();
	$gaugeUsedd = (float) ($usedd ?? 0);
	$gaugeTotald = max(1, (float) ($totald ?? 1));
	$gaugeTitled = (string) ($titled ?? 'Disk');
	$gaugeUdisk = (float) ($udisk ?? 0);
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
(function () {
    function renderServerInfoGauges() {
        var memory = document.getElementById('server_mem_gauge');
        var disk = document.getElementById('server_disk_gauge');
        if (!window.JustGage || !memory || !disk || memory.dataset.ready === 'true') return;
        memory.dataset.ready = 'true';
        disk.dataset.ready = 'true';
        new JustGage({id: 'server_mem_gauge', value: <?php echo $gaugeUsedmem; ?>, min: 0, max: <?php echo $gaugeTotalmem; ?>, title: '<?php echo htmlspecialchars($gaugeTitlem, ENT_QUOTES, 'UTF-8'); ?>', label: '<?php echo $gaugeUmem; ?> %', levelColors: ['#87CEFA', '#87CEFA', '#87CEFA'], levelColorsGradient: false});
        new JustGage({id: 'server_disk_gauge', value: <?php echo $gaugeUsedd; ?>, min: 0, max: <?php echo $gaugeTotald; ?>, title: '<?php echo htmlspecialchars($gaugeTitled, ENT_QUOTES, 'UTF-8'); ?>', label: '<?php echo $gaugeUdisk; ?> %', levelColors: ['#87CEFA', '#87CEFA', '#87CEFA'], levelColorsGradient: false});
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderServerInfoGauges, {once: true});
    } else {
        renderServerInfoGauges();
    }
}());
</script>
<?php
}
?>
