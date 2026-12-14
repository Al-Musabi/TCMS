<?php
    session_start();
    if(!isset($_SESSION['email']))
        {
            header("Location:LoginPage.php");
            exit();
        }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2>Training System</h2>
    </header>
    
    <main>
        <nav class="navbar">
            <a href="dashboard.html">Dashboard</a>
            <a href="Add-Instructor.html">Instructors</a>
            <a href="#">Dashboard</a>
            <a href="#">Instructors</a>
            <a href="#">Dashboard</a>
            <a href="#">Instructors</a>
        </nav>
        <section class="content">
            <p>
                <h1>This Admin Dashboard</h1>
                <p>Here we go</p>
            </p>
        </section>
    </main>

    <footer>
        <p>&copy 2026 Training System All right reserved</p>
    </footer>
</body>
</html>