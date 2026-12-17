<?php
    session_start();
    if(!isset($_SESSION['E_mail']) ||$_SESSION['Role'] !== 'Admin')
        {
            header("Location:../public/LoginPage.php");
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
                        <a href="dashboard.php"  class="sidebar-link" id="active">
                        <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">    
                        Dashboard</a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-link">
                            <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">
                            Courses</a>
                    </li>
                    <li>
                        <a href="Add-Instructor.php" class="sidebar-link">
                            <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">
                            Instructors</a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-link">
                            <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">
                            Students</a>
                    </li>
                </ul>
                <ul class="sidebar-bottom">
                    <li>
                        <a href="#" class="sidebar-link">
                            <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">
                            Setting</a>
                    </li>
                    <li>
                        <a href="logout.php" class="sidebar-link">
                            <img src="../assets/icons/log-out.svg" alt="" class="sidebar-icon">
                            Log Out</a>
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
                    <article class="stat-card">
                        <h3>Total Students</h3>
                        <p>250</p>
                    </article>

                    <article class="stat-card">
                        <h3>Total Courses</h3>
                        <p>20</p>
                    </article>

                    <article class="stat-card">
                        <h3>Total Instructor</h3>
                        <p>3</p>
                    </article>

                    <article class="stat-card">
                        <h3>Total Enrollments</h3>
                        <p>600</p>
                    </article>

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