<?php
include "./connect.php";

$employerId = filterRequest("employerId");

$sql = "
    SELECT 
    a.application_id,
    a.application_status,
    a.application_date,
    a.cv_path,
    a.application_coverLetter,
    
    j.job_id,
    j.job_name,
    j.job_field,

    js.jobseeker_id,
    js.jobseeker_firstName,
    js.jobseeker_lastName,
    js.jobseeker_email,
    js.jobseeker_phone,
    js.jobseeker_about,
    js.jobseeker_location,
    js.jobseeker_jobField,
    js.jobseeker_position,
    js.jobseeker_experience,
    js.jobseeker_education,
    js.jobseeker_skills,
    js.jobseeker_image
FROM applications a
JOIN jobs j ON a.job_id = j.job_id
JOIN job_seekers js ON a.jobseeker_id = js.jobseeker_id
WHERE j.employer_id = ?
ORDER BY a.application_date DESC;
";

$stmt = $con->prepare($sql);
$stmt->execute([$employerId]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = $stmt->rowCount();

echo json_encode([
    "status" => "success",
    "count" => $count,
    "data" => $data
]);
?>