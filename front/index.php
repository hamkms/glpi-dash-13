<?php
global $DB;

Session::checkLoginUser();

$query_lay = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'layout' AND users_id = ".$_SESSION['glpiID']." ";																
$result_lay = $DB->doQuery($query_lay);					
$layout = $DB->result($result_lay,0,'value');

if($layout == '0') {
    include 'index2.php';
} else {
    include 'index1.php';
}
