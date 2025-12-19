<?php
include "../connect.php";

$stmt = $con->prepare("
    SELECT jobs.*, employer.employer_businessName 
    FROM jobs 
    LEFT JOIN employer ON employer.employer_id = jobs.employer_id
");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($data);
?>