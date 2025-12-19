<?php
header("Content-Type: application/json");
include "../connect.php";

$response = [];


// 1) monthly employers
$stmt = $con->prepare("
    SELECT 
        DATE_FORMAT(employer_creationDate, '%Y-%m') AS month,
        COUNT(*) AS total
    FROM employer
    GROUP BY month
    ORDER BY month
");
$stmt->execute();
$response['employers_monthly'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


// 2) monthly job seekers
$stmt = $con->prepare("
    SELECT 
        DATE_FORMAT(jobseeker_creationDate, '%Y-%m') AS month,
        COUNT(*) AS total
    FROM job_seekers
    GROUP BY month
    ORDER BY month
");
$stmt->execute();
$response['jobseekers_monthly'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


// 3) monthly posts
$stmt = $con->prepare("
    SELECT 
        DATE_FORMAT(job_date, '%Y-%m') AS month,
        COUNT(*) AS total
    FROM jobs
    GROUP BY month
    ORDER BY month
");
$stmt->execute();
$response['posts_monthly'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

 // 4) application status counts
$stmt = $con->prepare("
    SELECT 
        application_status AS status,
        COUNT(*) AS total
    FROM applications
    GROUP BY status
");
$stmt->execute();
$response['applications_status'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($response);
?>