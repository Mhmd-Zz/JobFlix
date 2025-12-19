<?php
ob_clean();
header("Content-Type: application/json; charset=utf-8");
include "./connect.php";

$seekerId = filterRequest("seekerId");
$jobId = filterRequest("jobId");
$coverLetter = filterRequest("coverLetter");
$cvPath = "";

if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/cvs/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileTmp = $_FILES['cv']['tmp_name'];
    $fileName = basename($_FILES['cv']['name']);
    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
    $newFileName = uniqid('cv_') . "." . $fileExt;
    $destination = $uploadDir . $newFileName;

    if (!move_uploaded_file($fileTmp, $destination)) {
        echo json_encode([
            "success" => false,
            "message" => "Failed to upload CV"
        ]);
        exit;
    }
    $cvPath = $destination;
}

$stmt = $con->prepare("Select * From applications Where job_id = ?"); 
$stmt->execute(array($jobId));
$count = $stmt->rowCount();

if($count > 0){
    failureJson("You Applied For This Before"); 
}else{
    $data = array(
    "jobseeker_id" => $seekerId,
    "job_id" => $jobId,
    "cv_path" => $cvPath,
    "application_coverLetter" => $coverLetter,
);

$result = insertData("applications", $data,false);

if ($result) {
    echo json_encode([
        "success" => true,
        "message" => "Application submitted successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to submit application"
    ]);
}
}
exit;