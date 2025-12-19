<?php
include "./connect.php";

$id = filterRequest("id");
$aboutus = filterRequest("aboutus");
$location = filterRequest("location");
$email = filterRequest("email");
$phone = filterRequest("phone");

$data = array(
    "employer_aboutus"      => $aboutus,
    "employer_location"   => $location,
    "employer_email"     => $email,
    "employer_phone"     => $phone,
);

updateData("employer", $data, "employer_id = $id");

?>