<?php
    session_start();
    if(!isset($_SESSION['E_mail']) || $_SESSION['Role'] !== 'Instructor')
        {
            header("Location:../public/LoginPage.php");
            exit();
        }
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/style/PublicStyle.css">
</head>
<body>
    <header>

        <nav >
            <a href="../public/index.php">Home Page</a>
            <a href="#">My Courses</a>
            <a href="#">Add Course</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Course Information:</h2>
            <form action="addcourse.php" method="Post">
                 <p>
                    <label for="Course-Name">Course Name</label>
                    <input type="text" name="coursename" id="Course-Name" required>
                </p>

                

                <p>
                    <label for="Course-Price">Price</label>
                    <input type="text" id="Course-Price" name="courseprice"required>
                </p>

                <p>
                    <label for="Duration-Hour">Duration Hour</label>
                    <input type="text" name="coursehour" id="Duration-Hour">
                </p>
                
                <p>
                    <label for="Course-Image">Course Image</label>
                    <input type="text" id="Course-Image" name="courseimage" accept="image/*" >
                </p>

                <p>
                    <label for="Course-Descrp" style="vertical-align: top; margin: 10px 0;">Course Description</label>
                    <textarea name="coursedescrp" id="Course-Descrp"></textarea>
                </p>

                <p>
                    <input type="submit" value="Submit Data">
                </p>
            </form>
        </section>
    </main>
    <footer>
        <p>All rights reserved to &copy; TCMS Team</p>
    </footer>
</body>
</html>