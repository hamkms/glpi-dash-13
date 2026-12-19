<?php


Session::checkLoginUser();
Session::checkRight("profile", READ);

global $DB;
global $CFG_GLPI;

$ent_id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

if ($ent_id <= 0) {
    http_response_code(400);
    echo htmlescape(__('Invalid entity ID.'));
    exit;
}

$entity_check = new Entity();
if (!$entity_check->getFromDB($ent_id)) {
    http_response_code(404);
    echo htmlescape(__('Entity not found.'));
    exit;
}

if (!Session::haveRight(Entity::$rightname, UPDATE)) {
    http_response_code(403);
    echo htmlescape(__('You do not have permission to modify this entity.'));
    exit;
}

if(isset($_POST["lng"]) && isset($_POST["lat"])) {

	$lng = isset($_POST["lng"]) ? (float) $_POST["lng"] : null;
	$lat = isset($_POST["lat"]) ? (float) $_POST["lat"] : null;

	if ($lng === null || $lat === null || $lng < -180 || $lng > 180 || $lat < -90 || $lat > 90) {
	    http_response_code(400);
	    echo htmlescape(__('Invalid coordinates.'));
	    exit;
	}

	$entity = new Entity();
	if (!$entity->getFromDB($ent_id)) {
	    http_response_code(404);
	    echo htmlescape(__('Entity not found.'));
	    exit;
	}
	$location = $entity->fields['name'];

	$insert = "
		INSERT INTO glpi_plugin_dashboard_map (entities_id, location, lat, lng)
		VALUES ('$ent_id', '" . $DB->escape($location) . "', '$lat', '$lng')
		ON DUPLICATE KEY UPDATE lat='$lat', lng='$lng'";

	$DB->doQuery($insert) or die ("error inserting coordinates");

	header('Location: ' . $CFG_GLPI['root_doc'] . '/front/entity.form.php?id=' . $ent_id);
	exit;
}

if($_POST["lng"] == "" && $_POST["lat"] == "") {

	$query = "DELETE FROM glpi_plugin_dashboard_map WHERE entities_id = " . $ent_id;
	$DB->doQuery($query) or die ("error removing coordinates");

	header('Location: ' . $CFG_GLPI['root_doc'] . '/front/entity.form.php?id=' . $ent_id);
	exit;
}

?>

