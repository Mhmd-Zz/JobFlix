<?php
include "../connect.php";

$email = filterRequest("email"); 
$password = sha1($_POST['password']); // لتشفير الباسوورد


// $stmt = $con->prepare("Select * From job_seekers Where jobseeker_email = ? AND jobseeker_password = ? "); 
// $stmt->execute(array($email ,$password));
// $count = $stmt->rowCount();

// if($count > 0){ 
//     successJson(); // functions file ميثود موجودة بال 
// }else{
//     failureJson("You do not have an account");
// }

getData("job_seekers","jobseeker_email = ? AND jobseeker_password = ?",array($email ,$password));

?>