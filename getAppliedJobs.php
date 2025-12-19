<?php
include "./connect.php";

$seekerId = filterRequest("seekerId");

$sql = "
    SELECT 
        a.application_id,
        a.job_id,
        a.application_status,
        a.cv_path,
        a.application_coverLetter,
        a.application_date,
        
        j.job_name,
        j.job_details,
        j.job_location,
        j.job_type,
        j.job_salary,
        j.job_salaryCurrency,
        j.job_requirements,
        j.job_field,
        j.job_owner
    FROM applications a
    INNER JOIN jobs j ON a.job_id = j.job_id
    WHERE a.jobseeker_id = ?
    ORDER BY a.application_date DESC
";

$stmt = $con->prepare($sql);
$stmt->execute([$seekerId]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = $stmt->rowCount();

echo json_encode([
    "status" => "success",
    "count" => $count,
    "data" => $data
]);
?>