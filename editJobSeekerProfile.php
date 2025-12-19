<?php
include "./connect.php";

$id = filterRequest("id");
$about = filterRequest("about");
$location = filterRequest("location");
$position = filterRequest("position");
$email = filterRequest("email");
$phone = filterRequest("phone");
$experienceYears = filterRequest("experienceYears");
$education = filterRequest("education");
$skills = filterRequest("skills");

$data = array(
    "jobseeker_about"      => $about,
    "jobseeker_location"   => $location,
    "jobseeker_position"   => $position,
    "jobseeker_email"     => $email,
    "jobseeker_phone"     => $phone,
    "jobseeker_experience" => $experienceYears,
    "jobseeker_education"  => $education,
    "jobseeker_skills"     => $skills,
);

updateData("job_seekers", $data, "jobseeker_id = $id");

?>