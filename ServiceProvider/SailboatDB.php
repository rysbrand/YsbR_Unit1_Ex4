<?php
include('Sailboat.php');

class SailboatDB {
    public function getSailboat($boatName) {
        $boat = new Sailboat();

        $boat->setboatName($boatName);

        if ($boatName === "sunfish") {
            $boat->setboatName("Sunfish");
            $boat->setownerName("Oliver");
            $boat->setnumberOfSails(1);
            $boat->setPrice(5200.00);
        }
        else if ($boatName === "clownfish") {
            $boat->setboatName("ClownFish");
            $boat->setownerName("Oliver");
            $boat->setnumberOfSails(1);
            $boat->setPrice(6900.00);
        }
        else if ($boatName === "swordfish") {
            $boat->setboatName("Swordfish");
            $boat->setownerName("Oliver");
            $boat->setnumberOfSails(2);
            $boat->setPrice(12500.00);
        }
        else if ($boatName === "redfish") {
            $boat->setboatName("Redfish");
            $boat->setownerName("Oliver");
            $boat->setnumberOfSails(2);
            $boat->setPrice(18500.00);
        }
        else if ($boatName === "bluefish") {
            $boat->setboatName("Bluefish");
            $boat->setownerName("Oliver");
            $boat->setnumberOfSails(2);
            $boat->setPrice(245000.00);
        }
        else {
            $boat->setboatName("Unknown Sailboat");
        }
        return $boat;
    }
}
?>