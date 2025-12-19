<?php
include "./connect.php";

$id = filterRequest("id");
$aboutme = filterRequest("aboutme");
$location = filterRequest("location");
$experience = filterRequest("experience");
$education = filterRequest("education");
$position = filterRequest("position");
$skills = filterRequest("skills");


$data = array(
    "jobseeker_about"      => $aboutme,
    "jobseeker_location"   => $location,
    "jobseeker_experience" => $experience,
    "jobseeker_education"  => $education,
    "jobseeker_position"   => $position,
    "jobseeker_skills"     => $skills,
);

// if (isset($_FILES['cv'])) {
//     $cvName = uploadCV("cv");  
//     if ($cvName != "fail") {
//         $data["jobseeker_cv"] = $cvName;
//     }
// }

updateData("job_seekers", $data, "jobseeker_id = $id");

?>