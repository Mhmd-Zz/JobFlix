<?php
include "./connect.php";

$employerId = filterRequest("employerId");
$seekerId = filterRequest("seekerId");
$jobId = filterRequest("jobId");
$contractTitle = filterRequest("contractTitle");
$contractBody = filterRequest("contractBody");
$contractSalary = filterRequest("contractSalary");
$contractStartDate = filterRequest("contractStartDate");
$contractEndDate = filterRequest("contractEndDate");
$companySignature = filterRequest("companySignature");

$data = array(
    "employer_id" => $employerId,
    "jobseeker_id" => $seekerId,
    "job_id" => $jobId,
    "contract_title" => $contractTitle,
    "contract_body" => $contractBody,
    "salary" => $contractSalary,
    "start_date" => $contractStartDate,
    "end_date" => $contractEndDate
);
insertData("contracts",$data);
?>