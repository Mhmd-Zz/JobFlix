<?php
include "./connect.php";
$seekerId = filterRequest("seekerId");

$sql = "
    SELECT
    j.job_id,
    j.job_name,
    j.job_field,
    j.job_details,
    j.job_requirements,
    j.job_type,
    j.job_salaryCurrency,

    e.employer_id,
    e.employer_businessName,
    e.employer_email,
    e.employer_phone,
    e.employer_aboutus,
    e.employer_location,
    e.employer_image,

    c.contract_id,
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
JOIN employer e ON c.employer_id = e.employer_id
WHERE c.jobseeker_id = ?
ORDER BY c.created_at DESC;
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