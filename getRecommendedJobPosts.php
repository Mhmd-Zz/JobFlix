<?php
include "./connect.php";

$field = filterRequest("field");

$stmt = $con->prepare("SELECT * From jobs Where job_field = ? Order By job_date DESC Limit 10");
$stmt->execute(array($field));
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = $stmt->rowCount();

if($count > 0){
    echo json_encode(array("status" => "success" , "data" => $data));
}else{
    failureJson("No jobs found for this field");
}
?>