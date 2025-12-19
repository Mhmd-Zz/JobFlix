<?php
include "./connect.php";

$employerId = filterRequest("employerId");
$jobTitle = filterRequest("jobTitle");
$jobDescription = filterRequest("jobDescription");
$jobRequirements  =filterRequest("jobRequirements");
$jobField  =filterRequest("jobField");
$jobType  =filterRequest("jobType");
$jobLocation  =filterRequest("jobLocation");
$jobSalary  =filterRequest("jobSalary");
$jobSalaryCurrency = filterRequest("jobSalaryCurrency");
$jobOwner = filterRequest("jobOwner");

$data = array(
    "employer_id" => $employerId,
    "job_name" => $jobTitle,
    "job_details" => $jobDescription,
    "job_requirements" => $jobRequirements,
    "job_field" => $jobField,
    "job_type" => $jobType,
    "job_location" => $jobLocation,
    "job_salary" => $jobSalary,
    "job_salaryCurrency" => $jobSalaryCurrency,
    "job_owner" => $jobOwner
);

insertData("jobs",$data)
?>