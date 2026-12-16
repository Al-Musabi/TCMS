<?php
    session_start();
    if(!isset($_SESSION['E_mail']))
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
    <link rel="stylesheet" href="../assets/style/AdminStyle.css">
</head>
<body>

    <header>
        <h2>Training System</h2>
    </header>
    
    <main>

        <aside>
            <nav >
                <ul>
                    <li>
                        <a href="dashboard.php" class="active">Dashboard</a>
                    </li>
                    <li>
                        <a href="#">Courses</a>
                    </li>
                    <li>
                        <a href="Add-Instructor.php">Instructors</a>
                    </li>
                    <li>
                        <a href="#">Students</a>
                    </li>
                </ul>
            </nav>
        </aside>

        <section>

           <header>
            <h1>Admin Dashboard</h1>
           </header>

           <section class="dashboard-content">
                <section class="statistics">

                </section>

                <section class="recent-enrollments">

                </section>

                <section class="recent-courses">
                    
                </section>
           </section>

        </section>
    </main>

    <footer>
        <p>&copy 2026 Training System All right reserved</p>
    </footer>
</body>
</html>