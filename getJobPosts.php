<?php
include "./connect.php";

$employerId = filterRequest("employerId");

getAllData("jobs","employer_id = ?",array($employerId));
?>