<?php
require_once __DIR__ . '/../inc/auth_gate.php';
global $DB;

$inventoryEntities = ($sel_ent == '' || $sel_ent == -1)
    ? array_map('intval', $_SESSION['glpiactiveentities'])
    : [(int) $sel_ent];
$inventoryEntityFilter = 'AND item.entities_id IN (' . implode(',', $inventoryEntities) . ')';

$reports = [
    'Monitor' => [
        'table' => 'glpi_monitors',
        'title' => _n('Monitor', 'Monitors', 2),
        'form' => 'monitor.form.php',
        'filter' => $inventoryEntityFilter,
        'type_table' => 'glpi_monitortypes',
        'type_field' => 'monitortypes_id',
        'model_table' => 'glpi_monitormodels',
        'model_field' => 'monitormodels_id',
    ],
    'Printer' => [
        'table' => 'glpi_printers',
        'title' => _n('Printer', 'Printers', 2),
        'form' => 'printer.form.php',
        'filter' => $inventoryEntityFilter,
        'type_table' => 'glpi_printertypes',
        'type_field' => 'printertypes_id',
        'model_table' => 'glpi_printermodels',
        'model_field' => 'printermodels_id',
    ],
    'NetworkEquipment' => [
        'table' => 'glpi_networkequipments',
        'title' => _n('Network equipment', 'Network equipment', 2),
        'form' => 'networkequipment.form.php',
        'filter' => $inventoryEntityFilter,
        'type_table' => 'glpi_networkequipmenttypes',
        'type_field' => 'networkequipmenttypes_id',
        'model_table' => 'glpi_networkequipmentmodels',
        'model_field' => 'networkequipmentmodels_id',
    ],
    'Peripheral' => [
        'table' => 'glpi_peripherals',
        'title' => _n('Peripheral', 'Peripherals', 2),
        'form' => 'peripheral.form.php',
        'filter' => $inventoryEntityFilter,
        'type_table' => 'glpi_peripheraltypes',
        'type_field' => 'peripheraltypes_id',
        'model_table' => 'glpi_peripheralmodels',
        'model_field' => 'peripheralmodels_id',
    ],
    'Software' => [
        'table' => 'glpi_softwares',
        'title' => _n('Software', 'Softwares', 2),
        'form' => 'software.form.php',
        'filter' => $inventoryEntityFilter . ' AND item.is_deleted = 0 AND item.is_template = 0',
        'type_table' => 'glpi_softwarecategories',
        'type_field' => 'softwarecategories_id',
        'model_table' => null,
        'model_field' => null,
    ],
];

if (!isset($reports[$inventoryReportType])) {
    return;
}

$report = $reports[$inventoryReportType];
$typeJoin = $report['type_table'] === null
    ? ''
    : 'LEFT JOIN `' . $report['type_table'] . '` AS item_type ON item_type.id = item.`' . $report['type_field'] . '`';
$modelJoin = $report['model_table'] === null
    ? ''
    : 'LEFT JOIN `' . $report['model_table'] . '` AS item_model ON item_model.id = item.`' . $report['model_field'] . '`';
$typeSelect = $report['type_table'] === null ? 'NULL' : 'item_type.name';
$modelSelect = $report['model_table'] === null ? 'NULL' : 'item_model.name';
$isSoftware = $inventoryReportType === 'Software';
$serialSelect = $isSoftware ? 'NULL' : 'item.serial';
$inventoryNumberSelect = $isSoftware ? 'NULL' : 'item.otherserial';
$stateSelect = $isSoftware ? 'NULL' : 'states.name';
$stateJoin = $isSoftware ? '' : 'LEFT JOIN glpi_states AS states ON states.id = item.states_id';
$query = "
    SELECT item.id, item.name, {$serialSelect} AS serial,
           {$inventoryNumberSelect} AS otherserial, item.users_id,
           manufacturers.name AS manufacturer_name,
           {$stateSelect} AS state_name,
           {$typeSelect} AS type_name,
           {$modelSelect} AS model_name,
           locations.completename AS location_name
    FROM `{$report['table']}` AS item
    LEFT JOIN glpi_manufacturers AS manufacturers ON manufacturers.id = item.manufacturers_id
    {$stateJoin}
    LEFT JOIN glpi_locations AS locations ON locations.id = item.locations_id
    {$typeJoin}
    {$modelJoin}
    WHERE 1 = 1
      {$report['filter']}
    ORDER BY item.name, item.id";
if ($inventoryReportType === 'Software') {
    $query .= ' LIMIT 1000';
}
$result = $DB->doQuery($query);
if ($result === false) {
    echo '<p class="alert alert-danger">' . htmlspecialchars(__('Unable to load inventory report'), ENT_QUOTES, 'UTF-8') . '</p>';
    return;
}

$tableId = 'inventory_report_' . strtolower(preg_replace('/[^A-Za-z0-9]/', '_', $inventoryReportType));
echo '<h3>' . htmlspecialchars($report['title'], ENT_QUOTES, 'UTF-8') . '</h3>';
echo '<table class="table table-striped table-bordered table-hover dataTable inventory-report" id="' . $tableId . '"><thead><tr>';
foreach ([__('ID'), __('Name'), __('Serial number'), __('Inventory number'), __('Type'), __('Model'), __('Manufacturer'), __('Status'), __('User'), __('Location')] as $heading) {
    echo '<th>' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</th>';
}
echo '</tr></thead><tbody>';

while ($row = $DB->fetchAssoc($result)) {
    $id = (int) $row['id'];
    $values = [
        $id,
        $row['name'],
        $row['serial'],
        $row['otherserial'],
        $row['type_name'],
        $row['model_name'],
        $row['manufacturer_name'],
        $row['state_name'],
        getUserName($row['users_id']),
        $row['location_name'],
    ];
    echo '<tr><td>' . $id . '</td><td><a href="../../../../front/' . $report['form'] . '?id=' . $id . '" target="_blank">'
        . htmlspecialchars((string) ($values[1] ?? ''), ENT_QUOTES, 'UTF-8') . '</a></td>';
    foreach (array_slice($values, 2) as $value) {
        echo '<td>' . htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    }
    echo '</tr>';
}

echo '</tbody></table>';
?>
<script>
$(function () {
    $('#<?php echo $tableId; ?>').DataTable({
        dom: 'Blfrtip',
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        order: [[1, 'asc']],
        buttons: ['copyHtml5', 'csvHtml5', 'excelHtml5', 'print']
    });
});
</script>
