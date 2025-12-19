<?php
include "../connect.php";

$stmt = $con->prepare("
    SELECT applications.*, job_seekers.*, jobs.*  
    FROM applications 
    LEFT JOIN job_seekers ON job_seekers.jobseeker_id = applications.jobseeker_id
    LEFT JOIN jobs ON jobs.job_id = applications.job_id
");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($data);
?>