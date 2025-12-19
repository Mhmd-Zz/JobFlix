<?php
include "./connect.php";

$id = filterRequest("id");
$aboutus = filterRequest("aboutus");
$location = filterRequest("location");


$data = array(
    "employer_aboutus"      => $aboutus,
    "employer_location"   => $location,
);
updateData("employer", $data, "employer_id = $id");

?>