<?php
    session_start();
    if(!isset($_SESSION['E_mail'])||$_SESSION['Role'] !== 'Admin')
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
                        <a href="dashboard.php" class="sidebar-link">
                        <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">    
                        Dashboard</a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-link">
                            <img src="../assets/icons/settings.svg" alt="" class="sidebar-icon">
                            Courses</a>
                    </li>
                    <li>
                        <a href="Add-Instructor.php" class="sidebar-link" id="active">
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
                        <a href="../public/logout.php" class="sidebar-link">
                            <img src="../assets/icons/log-out.svg" alt="" class="sidebar-icon">
                            Log Out</a>
                    </li>
                </ul>
            </nav>
        </aside>

        <section>

            <header>
                <h1>Add New Instructor</h1>
           </header>

            <section class="main-section">
                <section>
                    <form action="Instructor_register.php" method="post">
                        <h2 style="padding: 20px 10px; color: rgb(124, 124, 124);">Add Instructor Info 🖋 :</h2>
                        <p>
                            <label for="Full-Name">Full Name</label>
                            <input type="text" name="fullname" id="Full-Name" required>
                        </p>
        
                        
        
                        <p>
                            <label for="Email">Email</label>
                            <input type="email" id="Email" name="email" placeholder="Example@gmail.com" required>
                        </p>
        
                        <p>
                            <label for="Salary">Salary</label>
                            <input type="text" name="salary" id="Salary">
                        </p>
        
                        <p>
                            <label for="Phone">Phone</label>
                            <input type="tel" name="phone" id="Phone">
                        </p>
                        
                        <p>
                            <label for="Password">Password</label>
                            <input type="password" id="Password" name="password" required>
                        </p><br><hr>
        
                        <p>
                            <input type="submit" value="Submit Data">
                        </p>
                    </form>
                </section>
                <section class="Instructor-Section">
                    <p>In this section we will display information about the instructors.</p>
                </section>
                

            </section><hr>
            
            
        </section>
    </main>

    <footer>
        <p>&copy 2026 Training System All right reserved</p>
    </footer>
</body>
</html>