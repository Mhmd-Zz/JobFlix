<?php
include "./connect.php";
$employerId = filterRequest("employerId");

$sql = "
    SELECT
    j.job_id,
    j.job_name,
    j.job_field,
    j.job_details,
    j.job_requirements,
    j.job_type,
    j.job_salaryCurrency,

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
    js.jobseeker_image,

    c.contract_title,
    c.contract_body,
    c.salary,
    c.start_date,
    c.end_date,
    c.contract_status,
    c.created_at,
    c.employer_signature,
    c.jobseeker_signature

FROM contracts c
JOIN jobs j ON c.job_id = j.job_id
JOIN job_seekers js ON c.jobseeker_id = js.jobseeker_id
WHERE c.employer_id = ?
ORDER BY c.created_at DESC;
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