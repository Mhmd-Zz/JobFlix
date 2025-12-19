<?php
include "../connect.php";

$fullName = filterRequest("fullName"); 
$email = filterRequest("email"); 
$password = sha1($_POST['password']);

$stmt = $con->prepare("SELECT * FROM admins WHERE admin_email = ?");
$stmt->execute([$email]);
$count = $stmt->rowCount();

if($count > 0){ 
    echo "The email already exists.";
} else {
    $stmt = $con->prepare("INSERT INTO admins (admin_name, admin_email, admin_password) VALUES (?, ?, ?)");
    $stmt->execute([$fullName, $email, $password]);
    header("Location: http://localhost:8012/jobflex/login.html");
    exit();
    //echo "Signup successful! You can now <a href='login.html'>login</a>.";
}
?>