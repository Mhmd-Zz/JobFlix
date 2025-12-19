<?php
include "../connect.php";

$email = filterRequest("email"); 
$password = sha1($_POST['password']); 

// $stmt = $con->prepare("Select * From employer Where employer_email = ? AND employer_password = ? "); 
// $stmt->execute(array($email ,$password));
// $count = $stmt->rowCount();

// if($count > 0){ 
//     successJson(); 
// }else{
//     failureJson("You do not have an account");
// }
getData("employer","employer_email = ? AND employer_password = ?",array($email ,$password));

?>