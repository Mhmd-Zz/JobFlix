<?php
include "./connect.php";

$employerId = filterRequest("employerId");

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

        s.jobseeker_id ,
        s.jobseeker_firstName,
        s.jobseeker_lastName,
        s.jobseeker_position,
        s.jobseeker_image

    FROM interviwes i
    INNER JOIN jobs j ON i.job_id = j.job_id
    INNER JOIN  job_seekers s ON i.seeker_id = s.jobseeker_id
    WHERE i.employer_id = ?
    ORDER BY i.interview_date ASC, i.interview_time ASC
";

$stmt = $con->prepare($sql);
$stmt->execute([$employerId]);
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