<?php
include "../connect.php";

$stmt = $con->prepare("SELECT * FROM employer");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);
?>