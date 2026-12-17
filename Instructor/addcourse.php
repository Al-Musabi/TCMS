<?php
session_start();
$InstructorID = $_SESSION['Instructor_ID'];

include '../includes/db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
    {

        $CourseName =mysqli_real_escape_string($conn,trim($_POST['coursename']));
        $CoursePrice =mysqli_real_escape_string($conn,trim($_POST['courseprice']));
        $CourseHour =mysqli_real_escape_string($conn,trim($_POST['coursehour']));
        $CourseImage ="assets/images/". $_POST['courseimage'];
        $CourseDescrption =mysqli_real_escape_string($conn,trim($_POST['coursedescrp']));
        
        $CourseQuery ="Insert into courses(Name,Description,DurationHour,ImagePath,Price,InstructorID)
        values ('$CourseName','$CourseDescrption','$CourseHour','$CourseImage','$CoursePrice','$InstructorID')";

        if(mysqli_query($conn,$CourseQuery))
                {
                    echo "<script> alert('Insert New Course done sucessfully');
                    window.location.href='../public/logout.php';
                    </script>";
                }else{
                    echo "<script> alert('There is Wrong');
                    window.location.href ='../public/RegPage.php';
                    </script>";
                }
            mysqli_close($conn);
    }

?>