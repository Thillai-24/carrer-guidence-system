<?php

include 'db.php';

$student_name = $_POST['student_name'];
$email = $_POST['email'];
$school_name = $_POST['school_name'];

$group_name = $_POST['group_name'];

if($group_name == "Others"){
    $group_name = $_POST['other_group'];
}

$phone = $_POST['phone'];

$interested_course = $_POST['interested_course'];

if($interested_course == "Others"){
    $interested_course = $_POST['other_course'];
}

$sql = "INSERT INTO registrations
(student_name, email, school_name, group_name, phone, interested_course)

VALUES

('$student_name', '$email', '$school_name', '$group_name', '$phone', '$interested_course')";

if(mysqli_query($conn, $sql)){

    echo "
<style>
body{
font-family:Arial;
background:#141e30;
color:white;
text-align:center;
padding-top:100px;
}
a{
background:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
}
</style>

<h1>Registration Successful ✅</h1>

<p>See you at the Career Guidance Program.</p>

<br>

<a href='index.php'>Go Back</a>
";
}
else{
    echo 'Error';
}

?>