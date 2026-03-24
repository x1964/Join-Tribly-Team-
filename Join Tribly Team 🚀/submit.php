<?php

$conn = new mysqli("localhost", "root", "", "tribly");

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$location = $_POST['location'];
$role = $_POST['role'];
$experience = $_POST['experience'];
$skills = $_POST['skills'];
$why = $_POST['why'];
$hours = $_POST['hours'];

$sql = "INSERT INTO applications 
(name, email, phone, location, role, experience, skills, why_join, hours)
VALUES 
('$name','$email','$phone','$location','$role','$experience','$skills','$why','$hours')";

$conn->query($sql);

echo "تم التقديم بنجاح 🚀";

?>