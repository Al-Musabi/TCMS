<?php
include '../includes/db_connect.php';
$current_page ="index";
$page_title="Training Courses System";
include '../includes/header.php';


$GetAllCourses =mysqli_query($conn,"Select Name,Description,DurationHour,ImagePath,Price ,users.FullName As InstructorName FROM courses INNER JOIN instructors ON courses.InstructorID = instructors.InstructorID INNER JOIN users on instructors.UserID = users.UserID");

?>
    
    <main>
        <section>
            <h2>Available Courses</h2>
            <p>Explore our avalavle training courses.</p>

                <div class="courses-container">
                    <?php while($row =mysqli_fetch_assoc($GetAllCourses)){?>
                    <div class="course-card">
                        <img src="../<?php echo $row['ImagePath'];?>" alt="AI Course">
                        <div class="course-info">
                            <h3><?php echo $row['Name'];?> </h3>
                            <p><?php echo $row['Description'];?>.</p>
                            <p>Instructor: <?php echo $row['InstructorName'];?></p>
                            <p>Duration: <?php echo $row['DurationHour'];?> Hour</p>
                            <p>Price: <?php echo $row['Price'];?>$</p>
                            <a href="Payment.php">Enroll to Course</a>

                        </div>
                    </div>
                    <?php }?>
                </div>

            

        </section>
    </main>
<?php include '../includes/footer.php';?>