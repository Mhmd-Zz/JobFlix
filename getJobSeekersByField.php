<?php
include "./connect.php";

$field = filterRequest("field");
$fieldDecoded = html_entity_decode($field, ENT_QUOTES, 'UTF-8');

$stmt = $con->prepare("SELECT * FROM job_seekers WHERE jobseeker_jobField = ? OR jobseeker_jobField = ?");
$stmt->execute(array($field, $fieldDecoded));
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($data) {
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    echo json_encode(["status" => "failed"]);
}
?>