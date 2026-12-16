<?php
$current_page="register";
$page_title ="Register Page";

include '../includes/header.php'

?>

    <main>
        <section>
            <h1>New Student Registeration Form </h1>
            <p>Please enter your basic information to contact</p>

            <form action="student_register.php" method="post">
                <p>
                    <label for="Full-Name">Full Name</label>
                    <input type="text" name="fullname" id="Full-Name" required>
                </p>

                <p>
                    <label for="Reg-No">Register Number</label>
                    <input type="text" name="register_number" id="Reg-No">
                </p>

                <p>
                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="email" placeholder="Example@gmail.com" required>
                </p>

                <p>
                    <label for="Phone">Phone</label>
                    <input type="tel" name="phone" id="Phone">
                </p>
                
                <p>
                    <label for="Password">Password</label>
                    <input type="password" id="Password" name="password" required>
                </p>

                <p>
                    <input type="submit" value="Submit Data">
                </p>

            </form>
        </section>
    </main>

<?php include '../includes/footer.php';?>