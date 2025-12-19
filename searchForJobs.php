<?php
include "./connect.php";

$jobField = filterRequest("jobField");
$jobFieldDecoded = html_entity_decode($jobField, ENT_QUOTES, 'UTF-8');
$jobType = filterRequest("jobType");
$jobLocation = filterRequest("jobLocation");
$minSalary = filterRequest("minSalary");
$maxSalary = filterRequest("maxSalary");

$stmt = $con->prepare("SELECT * FROM jobs 
    WHERE (job_field = ? OR job_field = ?) 
    AND job_type = ? 
    AND job_location = ? 
    AND job_salary >= ? 
    AND job_salary <= ?"
    );
$stmt->execute(array($jobField, $jobFieldDecoded, $jobType, $jobLocation, $minSalary, $maxSalary));
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($data) {
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    echo json_encode(["status" => "failed"]);
}
?>