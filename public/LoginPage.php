<?php
$current_page="login";
$page_title ="Login Page";
include '../includes/header.php'

?>
    <main>
        <section class="login-form">
            <p>
                <h2 style="text-align: center;">🔓 Login Page</h2>
                <p>Please Enter Your Email and Password :</p>
            </p>

            <form action="login.php" method="post">
                <p>
                <label for="email">User Name</label>
                <input type="text" name="email" id="email"  required>
                </p>
                
                <p>
                <label for="password">Password</label>
                <input type="password" name="password" id="password"required>
                </p>

                <p>
                    <input type="submit" value="Login">
                </p>
            
            </form>

            <p>Not registered?
            <a href="RegPage.php" style="text-decoration: none;">
                Create an account
            </a>
            </p>
        </section>
    </main>

    
