<?php
require_once __DIR__ . '/inc/sanitize_settings.php';

global $DB;

Session::checkLoginUser();
Session::checkRight("profile", READ);

// Theme / chart-color catalogs (base name => stored value + label).
$dashboard_themes = array(
    'default'  => 'default.css',
    'material' => 'material.css',
    'glpi'     => 'glpi.css',
    'graphite' => 'graphite.css',
    'nature'   => 'nature.css',
    'dark'     => 'dark.css',
    'trans'    => 'trans.css',
);
$dashboard_chart_themes = array(
    'default'      => 'default.js',
    'dark-unica'   => 'dark-unica.js',
    'sand-signika' => 'sand-signika.js',
    'grid-light'   => 'grid-light.js',
    'gray'         => 'gray.js',
);

// B1: handle the unified settings POST before any output (PRG).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $save_config = function($name, $value) use ($DB) {
        $query = "INSERT INTO glpi_plugin_dashboard_config (name, value, users_id)
                  VALUES ('".$name."', '".$DB->escape($value)."', '".$_SESSION['glpiID']."')
                  ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), value = '".$DB->escape($value)."' ";
        $DB->doQuery($query);
    };

    $updated = false;

    // entity selection (multi; -1 = all entities)
    if (isset($_POST['sel_ent'])) {
        $ents_sel = is_array($_POST['sel_ent']) ? array_map('intval', $_POST['sel_ent']) : array();
        $user_entities = array_map('intval', Profile_User::getUserEntitiesForRight($_SESSION['glpiID'], Ticket::$rightname, Ticket::READALL));

        if (in_array(-1, $ents_sel)) {
            $save_config('entity', implode(',', $user_entities));
        } else {
            $valid_sel = array_values(array_intersect($ents_sel, $user_entities));
            if (!empty($ents_sel) && empty($valid_sel)) {
                http_response_code(400);
                echo htmlescape(__('No accessible entities found for tickets.', 'dashboard'));
                exit;
            }
            $save_config('entity', implode(',', $valid_sel));
        }
        $updated = true;
    }

    // years in index (0 = all, 1..100 = N years back)
    if (isset($_POST['num']) && $_POST['num'] !== '') {
        $num = (int) $_POST['num'];
        if ($num < 0 || $num > 100) {
            http_response_code(400);
            echo htmlescape(__('Invalid number of years.', 'dashboard'));
            exit;
        }
        $save_config('num_years', $num);
        $updated = true;
    }

    // status filter for tickets page (multi)
    if (isset($_POST['sel_stat'])) {
        $status_arr = is_array($_POST['sel_stat']) ? array_map('intval', $_POST['sel_stat']) : array();
        $save_config('status', implode(',', $status_arr));
        $updated = true;
    }

    // metric period ('0'..'7')
    if (isset($_POST['metric'])) {
        $metric = (string) $_POST['metric'];
        if (!in_array($metric, array('0', '1', '2', '3', '4', '5', '6', '7'), true)) {
            http_response_code(400);
            echo htmlescape(__('Invalid period.', 'dashboard'));
            exit;
        }
        $save_config('metric', $metric);
        $updated = true;
    }

    // theme (stored as "<base>.css")
    if (isset($_POST['theme'])) {
        $theme_base = (string) $_POST['theme'];
        if (!array_key_exists($theme_base, $dashboard_themes)) {
            http_response_code(400);
            echo htmlescape(__('Invalid theme.', 'dashboard'));
            exit;
        }
        $theme_stored = $dashboard_themes[$theme_base];
        $save_config('theme', $theme_stored);
        $_SESSION['theme'] = $theme_stored;
        $_SESSION['style'] = $theme_stored;
        $updated = true;
    }

    // chart colors (stored as "<base>.js")
    if (isset($_POST['charts_colors'])) {
        $colors_base = (string) $_POST['charts_colors'];
        if (!array_key_exists($colors_base, $dashboard_chart_themes)) {
            http_response_code(400);
            echo htmlescape(__('Invalid chart colors.', 'dashboard'));
            exit;
        }
        $colors_stored = $dashboard_chart_themes[$colors_base];
        $save_config('charts_colors', $colors_stored);
        $_SESSION['charts_colors'] = $colors_stored;
        $updated = true;
    }

    // tickets page toggles (yes/no)
    $ticket_toggles = array(
        'show_due'     => 'duedate',
        'show_entity'  => 'entity_cham',
        'show_loc'     => 'location',
        'show_popup'   => 'popup',
        'show_title'   => 'title',
    );
    foreach ($ticket_toggles as $post_name => $config_name) {
        if (isset($_POST[$post_name])) {
            $val = (string) $_POST[$post_name];
            if (!in_array($val, array('0', '1'), true)) {
                http_response_code(400);
                echo htmlescape(__('Invalid value.', 'dashboard'));
                exit;
            }
            $save_config($config_name, $val);
            $updated = true;
        }
    }

    // server info toggle
    if (isset($_POST['info'])) {
        $info = (string) $_POST['info'];
        if (!in_array($info, array('0', '1'), true)) {
            http_response_code(400);
            echo htmlescape(__('Invalid value.', 'dashboard'));
            exit;
        }
        $save_config('info', $info);
        $updated = true;
    }

    if ($updated) {
        header('Location: config.php');
        exit;
    }
}

// ---- render helpers ----

// yes/no dropdown for the unified form
function dashboard_yesno_select($name, $current) {
    $cur = (string) $current;
    $sel_no  = ($cur === '1') ? '' : ' selected';
    $sel_yes = ($cur === '1') ? ' selected' : '';
    echo "<select id='{$name}' name='{$name}' style='width: 130px;'>";
    echo "<option value='0'{$sel_no}>".__('No')."</option>";
    echo "<option value='1'{$sel_yes}>".__('Yes')."</option>";
    echo "</select>";
}

// split a stored comma-separated config row into a flat array
function dashboard_parse_values($row) {
    if (!is_array($row)) {
        return array();
    }
    $out = array();
    foreach ($row as $v) {
        $parts = explode(',', $v);
        if (count($parts) > 1) {
            $out = array_merge($out, $parts);
        } else {
            $out[] = $v;
        }
    }
    return $out;
}

// read a single config value for the current user
function dashboard_get_config($DB, $name) {
    $sql = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = '".$DB->escape($name)."' AND users_id = '".$_SESSION['glpiID']."'";
    $res = $DB->doQuery($sql);
    return $DB->result($res, 0, 'value');
}

?>
<!DOCTYPE html>
<html>
<head>
<meta content="text/html; charset=UTF-8" http-equiv="content-type">
<title> GLPI - <?php echo __('Setup'); ?> </title>
<meta charset="utf-8">

<link rel="icon" href="../img/dash.ico" type="image/x-icon" />
<link rel="shortcut icon" href="../img/dash.ico" type="image/x-icon" />
<link href="./css/styles.css" rel="stylesheet" type="text/css">
<link href="./css/bootstrap.css" rel="stylesheet" type="text/css">
<link href="./css/bootstrap-responsive.css" rel="stylesheet" type="text/css">
<link href="./css/font-awesome.css" type="text/css" rel="stylesheet" />

<script src="./js/jquery.js" type="text/javascript"></script>
<script src="./inc/select2/select2.js" type="text/javascript"></script>
<link href="./inc/select2/select2.css" rel="stylesheet" type="text/css">

<?php echo '<link rel="stylesheet" type="text/css" href="./css/style-'.dashboard_allowed_theme($_SESSION['style'] ?? '').'">'; ?>
<link rel="stylesheet" type="text/css" href="./css/glpi12.css?v=20261230.1">
<script src="./js/glpi12-bridge.js"></script>

<style type="text/css">
.dashboard-config-page .cfg-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 14px; max-width: 1200px; margin: 0 auto; align-items: start; }
.dashboard-config-page .cfg-sec { background: var(--dashboard-surface); border: 1px solid var(--dashboard-border); border-radius: var(--dashboard-radius); box-shadow: var(--dashboard-shadow); padding: 14px 16px; }
.dashboard-config-page .cfg-sec-wide { grid-column: 1 / -1; }
.dashboard-config-page .cfg-sec-title { margin: 0 0 12px; font-size: 14px; font-weight: 600; color: var(--dashboard-accent); }
.dashboard-config-page .cfg-field { margin-bottom: 12px; }
.dashboard-config-page .cfg-field:last-child { margin-bottom: 0; }
.dashboard-config-page .cfg-field-label { font-weight: 600; font-size: 13px; margin-bottom: 5px; color: var(--dashboard-text); }
.dashboard-config-page .cfg-inline { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 9px; }
.dashboard-config-page .cfg-inline:last-child { margin-bottom: 0; }
.dashboard-config-page .cfg-inline label { font-size: 13px; font-weight: 400; color: var(--dashboard-text); }
.dashboard-config-page .cfg-row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
.dashboard-config-page .cfg-card { position: relative; display: inline-block; cursor: pointer; border: 2px solid var(--dashboard-border); border-radius: 6px; padding: 3px; line-height: 0; }
.dashboard-config-page .cfg-card input { position: absolute; opacity: 0; pointer-events: none; }
.dashboard-config-page .cfg-card img { display: block; width: 120px; border-radius: 3px; }
.dashboard-config-page .cfg-card.cfg-active { border-color: var(--dashboard-accent); box-shadow: 0 0 4px rgba(var(--dashboard-accent-rgb), .55); }
.dashboard-config-page .cfg-hint { color: var(--dashboard-muted); font-size: 12px; margin: 0 0 9px; }
.dashboard-config-page .cfg-savebar { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; max-width: 1200px; margin: 14px auto 0; padding: 10px 16px; background: var(--dashboard-surface); border: 1px solid var(--dashboard-border); border-radius: var(--dashboard-radius); box-shadow: var(--dashboard-shadow); }
.dashboard-config-page .cfg-savebar .cfg-hint { margin: 0; }
.dashboard-config-page .select2-container { max-width: 220px; }
.dashboard-config-page .cfg-field > .select2-container { max-width: 100%; width: 100% !important; }
</style>
</head>

<body class="dashboard-config-page">

<div id='content'>
    <div id='container-fluid'>

        <div id="head-tic" class="fluid">
            <a href="./index.php"><i class="fa fa-home" style="font-size:14pt; margin-left:5px; margin-top:15px;"></i><span></span></a>
            <div id="titulo" class="tit-config" style="margin-bottom: 25px;"> <a href="config.php" ><?php echo __('Setup')." ".__('Dashboard','dashboard'); ?> </a></div>
        </div>

        <?php
        // ---- load current settings ----
            $prev_ent_row   = $DB->doQuery("SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = '".$_SESSION['glpiID']."'");
            $prev_ent       = $DB->fetchAssoc($prev_ent_row);
            $selected_ents  = dashboard_parse_values($prev_ent);

            $prev_years     = dashboard_get_config($DB, 'num_years');
            $prev_status_row= $DB->doQuery("SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'status' AND users_id = '".$_SESSION['glpiID']."'");
            $prev_status    = $DB->fetchAssoc($prev_status_row);
            $selected_stat  = dashboard_parse_values($prev_status);
            $sel_period     = dashboard_get_config($DB, 'metric');
            $info_val       = dashboard_get_config($DB, 'info');
            $due_val        = dashboard_get_config($DB, 'duedate');
            $ent_cham_val   = dashboard_get_config($DB, 'entity_cham');
            $loc_val        = dashboard_get_config($DB, 'location');
            $pop_val        = dashboard_get_config($DB, 'popup');
            $tit_val        = dashboard_get_config($DB, 'title');

            $theme_val      = dashboard_get_config($DB, 'theme');
            $theme_base     = preg_replace('/\.css$/', '', (string) $theme_val);
            if (!array_key_exists($theme_base, $dashboard_themes)) { $theme_base = 'material'; }
            $colors_val     = dashboard_get_config($DB, 'charts_colors');
            $colors_base    = preg_replace('/\.js$/', '', (string) $colors_val);
            if (!array_key_exists($colors_base, $dashboard_chart_themes)) { $colors_base = 'default'; }

            // ---- entity list ----
            $entities = Profile_User::getUserEntitiesForRight($_SESSION['glpiID'], Ticket::$rightname, Ticket::READALL);
            $ents = implode(',', $entities);
            $sql_ent = "SELECT id, name, completename AS cname FROM `glpi_entities` WHERE id IN (".$ents.") ORDER BY `name` ASC";
            $result_ent = $DB->doQuery($sql_ent);
            $arr_ent = array();
            while ($row_result = $DB->fetchAssoc($result_ent)) {
                $arr_ent[$row_result['id']] = $row_result['cname'];
            }
            $arr_ent[-1] = __('All', 'dashboard');

            // ---- years list ----
            $query = "SELECT DISTINCT DATE_FORMAT( date, '%Y' ) AS year FROM glpi_tickets WHERE glpi_tickets.is_deleted = '0' AND date IS NOT NULL ORDER BY year DESC";
            $result = $DB->doQuery($query);
            $arr_years = array();
            while ($row_y = $DB->fetchAssoc($result)) {
                $arr_years[] = $row_y['year'];
            }
            $conta_y = count($arr_years);
            $year = date('Y');

            // ---- metric period options ----
            $metric_options = array(
                '0' => __('Total'),
                '1' => __('Current year', 'dashboard'),
                '2' => __('Current month', 'dashboard'),
                '3' => __('Last week'),
                '4' => __('Last 15 days', 'dashboard'),
                '5' => __('Last 30 days', 'dashboard'),
                '6' => __('Last 90 days', 'dashboard'),
                '7' => __('Last 180 days', 'dashboard'),
            );
            if ($sel_period === '' || $sel_period === null || $sel_period === false) { $sel_period = '0'; }
            $sel_period = (string) $sel_period;

            // ---- status options ----
            $status_options = array(
                '0' => __('All'),
                '1' => _x('status', 'New'),
                '2' => _x('status', 'Processing (assigned)'),
                '3' => _x('status', 'Processing (planned)'),
                '4' => __('Pending'),
            );
            ?>
            <form id="config-form" name="config-form" method="post" action="config.php">
                <div class="cfg-grid">

                    <section class="cfg-sec">
                        <h3 class="cfg-sec-title"><?php echo __('Data', 'dashboard'); ?></h3>
                        <div class="cfg-field">
                            <div class="cfg-field-label"><?php echo __('Entity', 'dashboard'); ?></div>
                            <select name="sel_ent[]" id="sel_ent" multiple="multiple">
                                <?php foreach ($arr_ent as $key => $option) {
                                    $sel = in_array((string) $key, array_map('strval', $selected_ents)) ? ' selected' : '';
                                    echo '<option value="'.htmlescape($key).'"'.$sel.'>'.htmlescape($option).'</option>'."\n";
                                } ?>
                            </select>
                        </div>
                        <div class="cfg-field">
                            <div class="cfg-field-label"><?php echo __('Status in Tickets page', 'dashboard'); ?></div>
                            <select name="sel_stat[]" id="sel_stat" multiple="multiple">
                                <?php foreach ($status_options as $val => $label) {
                                    $sel = in_array((string) $val, array_map('strval', $selected_stat)) ? ' selected' : '';
                                    echo '<option value="'.$val.'"'.$sel.'>'.htmlescape($label).'</option>'."\n";
                                } ?>
                            </select>
                        </div>
                        <div class="cfg-inline">
                            <label for="info"><?php echo __('Show Server info', 'dashboard'); ?></label>
                            <?php dashboard_yesno_select('info', $info_val); ?>
                        </div>
                    </section>

                    <section class="cfg-sec">
                        <h3 class="cfg-sec-title"><?php echo __('Periods', 'dashboard'); ?></h3>
                        <div class="cfg-inline">
                            <label for="num"><?php echo __('Period in index page', 'dashboard'); ?></label>
                            <select id='num' name='num'>
                                <option value=''><?php echo __('Select','dashboard'); ?></option>
                                <option value='0' <?php echo ((string) $prev_years === '0') ? 'selected' : ''; ?>><?php echo __('All'); ?></option>
                                <option value='1' <?php echo ((string) $prev_years === '1') ? 'selected' : ''; ?>><?php echo __('Current year', 'dashboard'); ?></option>
                                <?php for ($i = 2; $i <= $conta_y; $i++) {
                                    $sel = ((string) $prev_years === (string) $i) ? ' selected' : '';
                                    echo "<option value='".$i."'".$sel.">".$year.' - '.($arr_years[0]-($i-1))."</option>\n";
                                } ?>
                            </select>
                        </div>
                        <div class="cfg-inline">
                            <label for="metric"><?php echo __('Period for Metrics', 'dashboard'); ?></label>
                            <select id='metric' name='metric'>
                                <?php foreach ($metric_options as $val => $label) {
                                    $sel = ($sel_period === (string) $val) ? ' selected' : '';
                                    echo "<option value='".$val."'".$sel.">".$label."</option>\n";
                                } ?>
                            </select>
                        </div>
                    </section>

                    <section class="cfg-sec">
                        <h3 class="cfg-sec-title"><?php echo __('Tickets Page', 'dashboard'); ?></h3>
                        <div class="cfg-inline">
                            <label for="show_entity"><?php echo _sx('button', 'Show')." ".__('Entity'); ?></label>
                            <?php dashboard_yesno_select('show_entity', $ent_cham_val); ?>
                        </div>
                        <div class="cfg-inline">
                            <label for="show_loc"><?php echo _sx('button', 'Show')." ".__('Location'); ?></label>
                            <?php dashboard_yesno_select('show_loc', $loc_val); ?>
                        </div>
                        <div class="cfg-inline">
                            <label for="show_due"><?php echo _sx('button', 'Show')." ".__('Due Date', 'dashboard'); ?></label>
                            <?php dashboard_yesno_select('show_due', $due_val); ?>
                        </div>
                        <div class="cfg-inline">
                            <label for="show_popup"><?php echo _sx('button', 'Show')." ".__('Popup','dashboard'); ?></label>
                            <?php dashboard_yesno_select('show_popup', $pop_val); ?>
                        </div>
                        <div class="cfg-inline">
                            <label for="show_title"><?php echo _sx('button', 'Show')." ".__('Title'); ?></label>
                            <?php dashboard_yesno_select('show_title', $tit_val); ?>
                        </div>
                    </section>

                    <section class="cfg-sec">
                        <h3 class="cfg-sec-title"><?php echo __('Widgets settings', 'dashboard'); ?></h3>
                        <p class="cfg-hint"><?php echo __('Widget layout is kept in your browser. Clearing resets it to the default layout.', 'dashboard'); ?></p>
                        <button class='btn btn-sm btn-primary' type='button' onclick="if(confirm('<?php echo htmlescape(__('Clear all widget settings?', 'dashboard')); ?>')){ window.localStorage.clear(); }"><?php echo __('Clear')." ".__('Settings'); ?></button>
                    </section>

                    <section class="cfg-sec cfg-sec-wide">
                        <h3 class="cfg-sec-title"><?php echo __('Appearance', 'dashboard'); ?></h3>
                        <div class="cfg-field">
                            <div class="cfg-field-label"><?php echo __('Theme', 'dashboard'); ?></div>
                            <div class="cfg-row">
                                <?php foreach ($dashboard_themes as $base => $file) {
                                    $active = ($base === $theme_base) ? ' cfg-active' : '';
                                    $checked = ($base === $theme_base) ? ' checked' : '';
                                    echo '<label class="cfg-card'.$active.'"><input type="radio" name="theme" value="'.$base.'"'.$checked.'><img src="./img/'.$base.'-t.png" alt="'.$base.'"></label>';
                                } ?>
                            </div>
                        </div>
                        <div class="cfg-field">
                            <div class="cfg-field-label"><?php echo __('Charts Theme', 'dashboard'); ?></div>
                            <div class="cfg-row">
                                <?php
                                $chart_preview = array(
                                    'default'      => 'defaultc-t.png',
                                    'dark-unica'   => 'dark-t.png',
                                    'sand-signika' => 'sand-t.png',
                                    'grid-light'   => 'clean-t.png',
                                    'gray'         => '',
                                );
                                $chart_label = array(
                                    'default'      => 'Default',
                                    'dark-unica'   => 'Dark Unica',
                                    'sand-signika' => 'Sand Signika',
                                    'grid-light'   => 'Grid-light',
                                    'gray'         => 'Gray',
                                );
                                foreach ($dashboard_chart_themes as $base => $file) {
                                    $active = ($base === $colors_base) ? ' cfg-active' : '';
                                    $checked = ($base === $colors_base) ? ' checked' : '';
                                    $preview = $chart_preview[$base];
                                    $label = $chart_label[$base];
                                    if ($preview !== '') {
                                        echo '<label class="cfg-card'.$active.'" title="'.htmlescape($label).'"><input type="radio" name="charts_colors" value="'.$base.'"'.$checked.'><img src="./img/'.$preview.'" alt="'.$base.'"></label>';
                                    } else {
                                        echo '<label class="cfg-card'.$active.'" title="'.htmlescape($label).'"><input type="radio" name="charts_colors" value="'.$base.'"'.$checked.'><span class="btn btn-sm btn-primary">'.$label.'</span></label>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </section>

                </div>

                <div class="cfg-savebar">
                    <span class="cfg-hint"><?php echo __('All changes are stored with the Save button below.', 'dashboard'); ?></span>
                    <button type='submit' class='btn btn-primary'><?php echo __('Save'); ?></button>
                </div>
                <?php Html::closeForm(); ?>

        </div>
    </div>

<script type="text/javascript">
$(function() {
    $("#sel_ent").select2();
    $("#sel_stat").select2();
    $("#num").select2();
    $("#metric").select2();
    $("#info").select2();
    $("#show_entity").select2();
    $("#show_loc").select2();
    $("#show_due").select2();
    $("#show_popup").select2();
    $("#show_title").select2();
});
</script>

</body>
</html>