<?php

class PluginDashboardConfig extends CommonDBTM {

   static protected bool $notable = true;

   static function getMenuName() {
      return 'dashboard-13';
   }

   static function getMenuContent() {
      global $CFG_GLPI;

      $menu = array();

       $menu['title']   = 'dashboard-13';
      $menu['page']    = '/plugins/dashboard/front/index.php';
      return $menu;
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
      switch (get_class($item)) {
         case 'Entity':
            return array(1 => __('Dashboard map','dashboard'));
         default:
            return '';
      }
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
      switch (get_class($item)) {
         case 'Entity':
            $config = new self();
            $config->showFormDisplay();
            break;
      }
      return true;
   }

   function showFormDisplay() {
      global $CFG_GLPI, $DB;

      if (!Config::canView()) {
         return false;
      }

      $ent_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

      if ($ent_id > 0) {
         $query_coo = "SELECT * FROM glpi_plugin_dashboard_map WHERE entities_id = ".$ent_id;
         $result_coo = $DB->doQuery($query_coo) or die ("erro");
         $ent_info = $DB->fetchAssoc($result_coo);

         $LNG = isset($ent_info['lng']) ? $ent_info['lng'] : '';
         $LAT = isset($ent_info['lat']) ? $ent_info['lat'] : '';
      }
      else {
         $LNG = '';
         $LAT = '';
      }

      $canedit = Session::haveRight(Config::$rightname, UPDATE);
      if ($canedit) {
         echo "<form name='form' action='../plugins/dashboard/front/map/insert_coord.php' method='post'>";
      }
      echo Html::hidden('config_context', ['value' => 'dashboard']);
      echo Html::hidden('config_class', ['value' => __CLASS__]);

      echo "<div class='center' id='tabsbody'>";

      echo "<table class='tab_cadre_fixe' style='width:95%;'>";

      echo "<tr><th colspan='4'>" . __('Setup') . "</th></tr>";

      echo "<tr class='tab_bg_2'></tr>";

      echo "<tr class='tab_bg_2'>";
      echo "<td>". __('Latitude') ."</td>";
      echo "<td><input type='text' class='form-control' id='lat' name='lat' value='". htmlescape((string) $LAT) ."'></td>";
      echo "</tr>";

      echo "<tr class='tab_bg_2'>";
      echo "<td width='110px'>". __('Longitude') ."</td>";
      echo "<td><input type='text' class='form-control' id='lng' name='lng' value='". htmlescape((string) $LNG) ."'></td>";
      echo "</tr>";

      echo "<tr class='tab_bg_2'><td>&nbsp;</td></tr>";

      echo "<td><input type='hidden' id='id' name='id' value='". htmlescape((string) $ent_id) ."'></td>";

      if ($canedit) {
         echo "<tr class='tab_bg_2'>";
         echo "<td colspan='4' class='center'>";
         echo "<input type='submit' name='update' class='submit' value=\"" . _sx('button', 'Save') . "\">";
         echo "</td></tr>";
      }

      echo "</table></div>";
      if ($canedit) {
         Html::closeForm();
      }
   }


}
