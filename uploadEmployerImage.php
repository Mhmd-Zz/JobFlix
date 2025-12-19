<?php
include "./connect.php";

$imagename = imageUpload("imagename");

if ($imagename != "fail") {
    $userId = $_POST['user_id']; 
    $stmt = $con->prepare("UPDATE employer SET employer_image = ? WHERE employer_id = ?");
    $stmt->execute(array($imagename,$userId));
    echo json_encode(array("status" => "success", "image" => $imagename));
} else {
    echo json_encode(array("status" => "failure", "message" => "Upload failed"));
}
?>