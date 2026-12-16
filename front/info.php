<?php

Session::checkLoginUser();

$pluginInfo = plugin_version_dashboard();
$pluginVersion = $pluginInfo['version'] ?? '1.1.0';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dashboard-13 - <?php echo htmlspecialchars(__('Info', 'dashboard'), ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <?php if (basename((string) ($_SESSION['style'] ?? '')) === 'default.css') { ?>
    <link rel="stylesheet" href="css/style-default.css">
    <?php } ?>
</head>
<body>
    <main class="container plugin-info card" style="max-width:54rem;margin:2rem auto;padding:clamp(1rem,3vw,2rem);">
        <h1>dashboard-13</h1>
        <p><strong><?php echo htmlspecialchars(__('Version'), ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars((string) $pluginVersion, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>For GLPI 12.0.x. License: GPL-2.0-or-later.</p>

        <h2>Project history</h2>
        <p>dashboard-13 is the logical community-maintained continuation of the original GLPI Dashboard project created by <a href="https://github.com/stdonato/glpi-dashboard">Stevenes Donato</a>. The original author and contributors retain credit for their work.</p>

        <h2>Maintainer</h2>
        <p>Ham.Hameleon · <a href="mailto:ham.kms@gmail.com">ham.kms@gmail.com</a></p>
        <p><a href="https://github.com/hamkms/glpi-dash-13">https://github.com/hamkms/glpi-dash-13</a></p>

        <h2>Acknowledgements</h2>
        <p>Thanks to the Russian-speaking GLPI community for active collaboration and support: <a href="https://t.me/glpi_ru">t.me/glpi_ru</a>.</p>

        <p><strong>License:</strong> GPLv2+ (GPL-2.0-or-later). See <code>COPYING.txt</code>. Third-party libraries retain their own license and attribution notices.</p>
    </main>
</body>
</html>
