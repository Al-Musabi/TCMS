<?php
$servername = "localhost";
$username = "root";
$password="";
$dbname ="trainingcourses_db";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn)
    {
        die("Connection Failed". mysqli_connect_errno());

    }

    mysqli_set_charset($conn,"utf8mb4");
?>