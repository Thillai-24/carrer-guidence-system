<?php

$conn = mysqli_connect("localhost", "root", "", "career_guidance");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>