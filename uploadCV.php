<?php
include "./connect.php";

$userId = filterRequest("userId");

if (isset($_FILES['cv'])) {
    $cvName = rand(1000, 10000) . "-" . $_FILES['cv']['name'];
    $cvTmp  = $_FILES['cv']['tmp_name'];
    $cvSize = $_FILES['cv']['size'];
    $allowedExt = array("pdf", "doc", "docx");

    $ext = strtolower(pathinfo($cvName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        echo json_encode(array("status" => "failure", "msg" => "Invalid file type"));
        exit();
    }

    if ($cvSize > 5 * 1024 * 1024) { 
        echo json_encode(array("status" => "failure", "msg" => "File too large"));
        exit();
    }

    $uploadDir = __DIR__ . "/upload/";
    $uploadFile = $uploadDir . $cvName;

    if (move_uploaded_file($cvTmp, $uploadFile)) {
        $stmt = $con->prepare("UPDATE job_seekers SET jobseeker_cv = ? WHERE jobseeker_id = ?");
        $stmt->execute(array($cvName, $userId));

        echo json_encode(["status" => "success", "cv" => $cvName]);
    } else {
        echo json_encode(["status" => "failure", "msg" => "Upload failed"]);
    }
} else {
    echo json_encode(["status" => "failure", "msg" => "No file uploaded"]);
}