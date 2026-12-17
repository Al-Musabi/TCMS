<?php
include '../includes/db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $FullName =mysqli_real_escape_string($conn,trim($_POST['fullname']));
        $Salary =mysqli_real_escape_string($conn,trim($_POST['salary']));
        $Email=mysqli_real_escape_string($conn,trim($_POST['email']));
        $Phone=mysqli_real_escape_string($conn,trim($_POST['phone']));
        $Pass =$_POST['password'];
        $Role = "Instructor";

        $checkQuery = "Select UserID from Users where email ='$Email'";
        $QueryResult =mysqli_query($conn,$checkQuery);

        if(mysqli_num_rows($QueryResult) >0)
            {
                echo "
                <script>
                    alert('this email already exist');
                    window.history.back();
                </script>";
                exit();
            }

        $hashPassword =password_hash($Pass ,PASSWORD_DEFAULT);
        
        $UserTableInsert ="Insert into users(FullName,Password,Email,Role,Phone)
        values('$FullName','$hashPassword','$Email','$Role','$Phone')";
        
        mysqli_query($conn,$UserTableInsert);
        $InsertedID =mysqli_insert_id($conn);

        $InstructorTableInsert ="Insert into instructors(Salary,UserID) 
        values('$Salary','$InsertedID')";

        
         if( mysqli_query($conn,$InstructorTableInsert))
                {
                    echo "<script> alert('Insert New Instructor done sucessfully');
                    window.location.href='../public/LoginPage.php';
                    </script>";
                }else{
                    echo "<script> alert('There is Wrong');
                    window.location.href ='Add-Instructor.php';
                    </script>";
                }
            mysqli_close($conn);

    }
?>