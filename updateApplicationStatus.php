<?php
include "./connect.php";

$applicationId = filterRequest("applicationId");
$newStatus = filterRequest("newStatus");

$data = array(
    "application_status" => $newStatus
);

updateData("applications",$data,"application_id = $applicationId");
?>