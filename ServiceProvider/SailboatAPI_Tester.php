<?php

include('SailboatAPI.php');

$sailboatapi = new SailboatAPI();

$sailboat = $sailboatapi->getSailboatString("sunfish");

print($sailboat);
?>
