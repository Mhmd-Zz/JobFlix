<?php
include "./connect.php";

$seekerId = filterRequest("seekerId");
$employerId = filterRequest("employerId");
$jobId = filterRequest("jobId");
$interviewDate = filterRequest("interviewDate");
$interviewTime = filterRequest("interviewTime");

$data = array(
    "seeker_id" => $seekerId,
    "employer_id" => $employerId,
    "job_id" => $jobId,
    "interview_date" => $interviewDate,
    "interview_time" => $interviewTime
);
insertData("interviwes",$data);
?>