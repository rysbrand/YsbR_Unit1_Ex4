 <?php
include ('SailboatDB.php');

class SailboatAPI {

    private $boatDB;


    public function createSailboatDBobject() {
        $this->boatDB= new SailboatDB();
    }

    public function getSailboatString($boatName) {
        if ($this->boatDB == NULL) {
            $this->createSailboatDBobject();
        }

        $boat = $this->boatDB->getSailboat($boatName);
        return $boat->toString();
    }
}
?>