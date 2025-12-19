<?php
include "./connect.php";

$stmt = $con->prepare("SELECT * FROM job_seekers ORDER BY jobseeker_creationDate DESC LIMIT 10");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = $stmt->rowCount();

if ($count > 0) {
    echo json_encode(array("status" => "success", "data" => $data));
} else {
    echo json_encode(array("status" => "failure", "message" => "No job seekers found"));
}
?>