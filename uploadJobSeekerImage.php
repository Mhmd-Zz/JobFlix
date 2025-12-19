<?php
include "./connect.php";

$imagename = imageUpload("imagename");

if ($imagename != "fail") {
    $userId = $_POST['user_id']; 
    $stmt = $con->prepare("UPDATE job_seekers SET jobseeker_image = ? WHERE jobseeker_id = ?");
    $stmt->execute(array($imagename,$userId));
    echo json_encode(array("status" => "success", "image" => $imagename));
} else {
    echo json_encode(array("status" => "failure", "message" => "Upload failed"));
}
?>