<?php

session_start();

if(!isset($_SESSION['User_ID'])){
    header("Location:../public/LoginPage.php");
    exit();
}


if($_SESSION['Role'] !== $requiredRole)
    {
        header("Location:../public/LoginPage.php");
        exit();
    }

?>