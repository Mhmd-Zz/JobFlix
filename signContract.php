<?php
include "./connect.php";
$contractId = filterRequest("contractId");
$jobSeekerSignature = filterRequest("jobSeekerSignature");
$contractStatus = "signed";

$data = array(
    "contract_status"     => $contractStatus,
    "jobseeker_signature" => $jobSeekerSignature,
);
updateData("contracts", $data, "contract_id = $contractId")
?>