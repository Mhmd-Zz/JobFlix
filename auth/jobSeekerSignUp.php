<?php
include "../connect.php";

$firstName = filterRequest("firstName");
$lasttName = filterRequest("lastName");
$nationalID = filterRequest("nationalID");
$email = filterRequest("email"); 
$phone = filterRequest("phone"); 
$password = sha1($_POST['password']); 
$jobField = filterRequest("jobField"); 


$stmt = $con->prepare("Select * From job_seekers Where jobseeker_email = ? OR jobseeker_phone = ? "); 
$stmt->execute(array($email , $phone));
$count = $stmt->rowCount();

if($count > 0){ 
    failureJson("The phone or email is already exists"); 
}else{
    $data = array(
        "jobseeker_firstName" => $firstName,
        "jobseeker_lastName" => $lasttName,
        "jobseeker_national_ID" => $nationalID,
        "jobseeker_email" => $email,
        "jobseeker_phone" => $phone,
        "jobseeker_password" => $password,
        "jobseeker_jobField" => $jobField,
    );
    insertData("job_seekers",$data);
}
?>