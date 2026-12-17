<?php
session_start();
include('../includes/db_connect.php');

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $Email = mysqli_real_escape_string($conn,trim($_POST['email']));
        $Pass = $_POST['password'];

        $EmailQuery ="Select * from users where email ='$Email'";
        $CheckUserIsExist =mysqli_query($conn,$EmailQuery);

        if(mysqli_num_rows($CheckUserIsExist) == 1)
            {
                $User =mysqli_fetch_array($CheckUserIsExist);
                if(password_verify($Pass,$User['Password']))
                    {
                        $UserID =$User['UserID'];
                        $_SESSION['Full_Name'] =$User['FullName'];
                        $_SESSION['Password'] =$User['Password'];
                        $_SESSION['E_mail'] =$User['Email'];
                        $_SESSION['Role'] =$User['Role'];
                        $_SESSION['Phone'] =$User['Phone'];
                        
                        switch($User['Role'])
                        {
                            case 'Admin':
                                $QuickQuery ="Select AdminID from administers where UserID ='$UserID'";
                                $AdminID =mysqli_query($conn,$QuickQuery);
                                $_SESSION['Admin_ID'] =$AdminID;
                                header("Location: ../Admin/dashboard.php");
                                exit();
                                break;

                            case 'Instructor':
                                $QuickQuery ="Select * from instructor where UserID ='$UserID'";
                                $Instructor =mysqli_fetch_array(mysqli_query($conn,$QuickQuery));
                                $_SESSION['Instructor_ID'] =$Instructor['InstructorID'];
                                
                                header("Location: ../Instructor/dashboard.php");
                               
                                exit();
                                break;
                                
                            case 'Student':
                                 $_SESSION['User_ID'] =$User['UserID'];
                                // header("Location: ../Instructor/dashboard.php"); in the future
                                header("Location: index.php");
                                exit();
                                break;

                        }
                    }
                    else{
                        echo "
                        <script> alert('Your Password Isn\'t Correct');
                        window.history.back();
                        </script>";
                        exit();
                    }
            }
            else{
            echo "  <script>
                    alert('This Account Dosen\'t Exist');
                    window.history.back();
                    </script>";
                    exit();
                }
    }
?>