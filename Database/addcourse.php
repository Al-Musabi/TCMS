<?php
session_start();
if(!isset($_SESSION['email']))
        {
            header("Location:LoginPage.php");
            exit();
        }

        $InstructorID=$_SESSION['Instructor_ID'];
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'Post')
    {
        $CourseName =mysqli_real_escape_string($conn,trim($_POST['coursename']));
        $CoursePrice =mysqli_real_escape_string($conn,trim($_POST['courseprice']));
        $CourseHour =mysqli_real_escape_string($conn,trim($_POST['coursehour']));
        $CourseImage =mysqli_real_escape_string($conn,trim($_POST['courseimage']));
        $CourseDescrption =mysqli_real_escape_string($conn,trim($_POST['coursedescrp']));

        $ImagePath ="assets/images/"+$CourseImage;
        
        $CourseQuery ="Insert into courses(Name,Description,DurationHour,ImagePath,Price,InstructorID)
        values('$CourseName','$CourseDescrption','$CourseHour','$ImagePath','$CoursePrice','$InstructorID')";

        if( mysqli_query($conn,$CourseQuery))
                {
                    echo "<script> alert('Insert New Course done sucessfully');
                    window.location.href='../index.php';
                    </script>";
                }else{
                    echo "<script> alert('There is Wrong');
                    window.location.href ='../RegPage.php';
                    </script>";
                }
            mysqli_close($conn);
    }

?>