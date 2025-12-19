<?php
include "./connect.php";

$seekerId = filterRequest("seekerId");

$sql = "
    SELECT 
        i.interview_id,
        i.interview_date,
        i.interview_time,

        j.job_id,
        j.job_name,
        j.job_details,
        j.job_location,
        j.job_type,
        j.job_salary,
        j.job_salaryCurrency,
        j.job_requirements,
        j.job_field,
        j.job_owner,

        e.employer_id ,
        e.employer_businessName,
        e.employer_location,
        e.employer_image

    FROM interviwes i
    INNER JOIN jobs j ON i.job_id = j.job_id
    INNER JOIN  employer e ON i.employer_id = e.employer_id
    WHERE i.seeker_id = ?
    ORDER BY i.interview_date ASC, i.interview_time ASC
";

$stmt = $con->prepare($sql);
$stmt->execute([$seekerId]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = $stmt->rowCount();

if($count > 0){
    echo json_encode([
    "status" => "success",
    "count" => $count,
    "data" => $data
]);
}else{
    echo json_encode([
    "status" => "failure",
    "count" => $count,
]);
}

?>