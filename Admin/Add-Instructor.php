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

            <h2 style="padding: 20px 10px; color: rgb(124, 124, 124);">Add Instructor Info 🖋 :</h2>
            <form action="../Database/Instructor_register.php" method="post">
                <p>
                    <label for="Full-Name">Full Name</label>
                    <input type="text" name="fullname" id="Full-Name" required>
                </p><br>

                

                <p>
                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="email" placeholder="Example@gmail.com" required>
                </p><br>

                <p>
                    <label for="Salary">Salary</label>
                    <input type="text" name="salary" id="Salary">
                </p><br>

                <p>
                    <label for="Phone">Phone</label>
                    <input type="tel" name="phone" id="Phone">
                </p><br>
                
                <p>
                    <label for="Password">Password</label>
                    <input type="password" id="Password" name="password" required>
                </p><br>

                <p>
                    <input type="submit" value="Submit Data">
                </p>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy 2026 Training System All right reserved</p>
    </footer>
</body>
</html>