<?php
include "../connect.php";

$firstName = filterRequest("firstName");
$lasttName = filterRequest("lastName");
$businessName = filterRequest("businessName");
$email = filterRequest("email"); 
$phone = filterRequest("phone"); 
$password = sha1($_POST['password']); // لتشفير الباسوورد
$companyNumber = filterRequest("companyNumber");

// (استخدمنا الايميل ورقم الهاتف لانهم ما بتكرروا)للتحقق اذا كان مسجل دخول من قبل ولا لا 
$stmt = $con->prepare("Select * From employer Where employer_email = ? OR employer_phone = ? "); 
$stmt->execute(array($email , $phone));
$count = $stmt->rowCount();

if($count > 0){ // يعني الايميل او رقم الهاتف موجودين من قبل 
    failureJson("The phone or email is already exists"); // functions file ميثود موجودة بال 
}else{
    $data = array(
        "employer_firstName" => $firstName,
        "employer_lastName" => $lasttName,
        "employer_businessName" => $businessName,
        "employer_email" => $email,
        "employer_phone" => $phone,
        "employer_password" => $password,
        "employer_companyNumber" => $companyNumber,
    );
    insertData("employer",$data);
}
?>