<?php

function plugin_init_dashboard() {

   global $PLUGIN_HOOKS;

   $PLUGIN_HOOKS["csrf_compliant"]["dashboard"] = true;

   Plugin::registerClass("PluginDashboardConfig", [
      "addtabon" => ["Entity"]
   ]);

    $PLUGIN_HOOKS["menu_toadd"]["dashboard"] = ["plugins" => "PluginDashboardConfig"];
    $PLUGIN_HOOKS["config_page"]["dashboard"] = "front/index.php";

}


function plugin_version_dashboard(){

   return [
      "name"      => "dashboard-13",
      "version"   => "1.1.10",
      "author"    => "Ham.Hameleon",
      "license"   => "GPLv2+",
      "homepage"  => "https://github.com/hamkms/glpi-dash-13",
      "requirements" => [
         "glpi" => [
            "min" => "12.0",
            "max" => "12.99"
         ]
      ]
   ];
}


function plugin_dashboard_check_prerequisites(){
   return true;
}


function plugin_dashboard_check_config($verbose=false){
   if ($verbose) {
      echo "Installed / not configured";
   }
   return true;
}
