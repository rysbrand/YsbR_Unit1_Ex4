<?php

class Sailboat {

    private $boatName;
    private $ownerName;
    private $numberOfSails;
    private $price;

    public function __construct() {
        $this->boatName = "Unknown Sailboat";
        $this->ownerName = "";
        $this->numberOfSails = 0;
        $this->price = 0.0;
    }

    public function getboatName() {
        return $this->boatName;
    }
    public function setboatName(string $boatName) {
        $this->boatName = $boatName;
    }

    public function getownerName() {
        return $this->ownerName;
    }

    public function setownerName(string $ownerName) {
        $this->ownerName = $ownerName;
    }

    public function getnumberOfSails() {
        return $this->numberOfSails;
    }

    public function setnumberOfSails(int $numberOfSails) {
        $this->numberOfSails = $numberOfSails;
    }

    public function getPrice() {
        return $this->price;
    }

    public function setPrice(int $price) {
        $this->price = $price;
    }


    public function getFormattedPrice():string {
        $formattedPrice = "$" . number_format($this->price, 2);
		return $formattedPrice;
    }

    public function toString(): string {
        $rString = $this->getboatName() . ", " . $this->getownerName() . ", " . $this->getnumberOfSails()
		. ", " . $this->getFormattedPrice();
		return $rString;
    }

}

?>