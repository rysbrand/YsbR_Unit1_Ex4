<?php
header("Content-type: application/json");
include('SailboatDB.php');

$boatName = $_REQUEST['Sailboat'];

$boatDB = new SailboatDB();
$boat = $boatDB->getSailboat($boatName);

$data = array();
$data['boatString'] = $boat->toString();
$data['boatName'] = $boat->getboatName();
$data['ownerName'] = $boat->getownerName();
$data['numberOfSails'] = $boat->getnumberOfSails();
$data['boatPrice'] = $boat->getFormattedPrice();

print(json_encode($data));
?>