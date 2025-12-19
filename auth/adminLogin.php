<?php
include "../connect.php";

$email = filterRequest("email");
$password = sha1($_POST['password']);

$stmt = $con->prepare("SELECT * FROM admins WHERE admin_email = ? AND admin_password = ?");
$stmt->execute([$email, $password]);
$user = $stmt->fetch();

if($user){
    session_start();
    $_SESSION['admin_name'] = $user['admin_name'];
    $_SESSION['admin_email'] = $user['admin_email'];
    header("Location: http://localhost:8012/jobflex/dashboard.html");
    exit();
} else {
    echo "Invalid email or password. <a href='login.html'>Try again</a>.";
}
?>