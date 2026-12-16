<?php
include '../includes/db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $FullName =mysqli_real_escape_string($conn,trim($_POST['fullname']));
        $RegisterNo =mysqli_real_escape_string($conn,trim($_POST['register_number']));
        $Email=mysqli_real_escape_string($conn,trim($_POST['email']));
        $Phone=mysqli_real_escape_string($conn,trim($_POST['phone']));
        $Pass =$_POST['password'];
        $Role = "Student";

        $checkQuery = "Select UserID from Users where email ='$Email'";
        $QueryResult =mysqli_query($conn,$checkQuery);

        if(mysqli_num_rows($QueryResult) >0)
            {
                echo "
                <script>
                    alert('this email already exist');
                    window.location.href ='LoginPage.php';
                </script>";
                exit();
            }

        $hashPassword =password_hash($Pass ,PASSWORD_DEFAULT);
        
        $UserTableInsert ="Insert into users(FullName,Password,Email,Role,Phone)
        values('$FullName','$hashPassword','$Email','$Role','$Phone')";
        
        mysqli_query($conn,$UserTableInsert);
        $InsertedID =mysqli_insert_id($conn);

        $StudentTableInsert ="Insert into students(RegisterNo,UserID) 
        values('$RegisterNo','$InsertedID')";

        
         if( mysqli_query($conn,$StudentTableInsert))
                {
                    echo "<script> alert('Insert New Student done sucessfully');
                    window.location.href='LoginPage.php';
                    </script>";
                }else{
                    echo "<script> alert('There is Wrong');
                    window.location.href ='RegPage.php';
                    </script>";
                }
            mysqli_close($conn);

    }
?>