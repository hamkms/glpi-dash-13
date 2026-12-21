<?php
require_once __DIR__ . '/auth_gate.php';

// Direct requests to asset partials do not inherit the parent page's filters.
$activeAssetEntities = array_map('intval', $_SESSION['glpiactiveentities'] ?? []);
$sel_ent ??= '';
if (!is_scalar($sel_ent)) {
    $sel_ent = '';
}
$selectedAssetEntity = (int) $sel_ent;
$assetFilterEntities = $sel_ent !== ''
    && $selectedAssetEntity !== -1
    && in_array($selectedAssetEntity, $activeAssetEntities, true)
        ? [$selectedAssetEntity]
        : $activeAssetEntities;

if ($assetFilterEntities === []) {
    $assetFilterEntities = [-1];
}

$assetEntityList = implode(',', $assetFilterEntities);
$ent_comp ??= 'AND glpi_computers.entities_id IN (' . $assetEntityList . ')';
$ent_mon ??= 'AND glpi_monitors.entities_id IN (' . $assetEntityList . ')';
$ent_print ??= 'AND glpi_printers.entities_id IN (' . $assetEntityList . ')';
$ent_net ??= 'AND glpi_networkequipments.entities_id IN (' . $assetEntityList . ')';
$ent_peri ??= 'AND glpi_peripherals.entities_id IN (' . $assetEntityList . ')';
$ent_phone ??= 'AND glpi_phones.entities_id IN (' . $assetEntityList . ')';
$ent_soft ??= 'AND glpi_softwares.entities_id IN (' . $assetEntityList . ')';
$ent_cart ??= 'AND glpi_cartridgeitems.entities_id IN (' . $assetEntityList . ')';
