<?php
$current_page="payment";
$page_title ="Payment Page";
include '../includes/header.php'

?>


<main class="checkout-container">

        <section class="page-title">
        <h1>Complete Your Purchase</h1>
        <p>Enter your information to get your course.</p>

        </section>

        <section class="checkout-form">

            <h2>Student Information</h2>

            <form id="checkoutForm">
                <p>
                <label for="studentName">Student Name</label>
                <input type="text" id="studentName"
                placeholder="Enter your full name" required>
                </p>

                <p>
                <label for="email">Email Address</label>
                <input type="email" id="email"
                placeholder="Enter your email" required>
                </p>
                <p>
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone"
                placeholder="Enter your phone number" required>
                </p>
                <p>

                
                <label for="course">Selected Course</label>

               
<select id="course" required>
    <option value="">Choose a course</option>
    <option value="Artificial Intelligence">Artificial Intelligence</option>
    <option value="Computer Science">Computer Science</option>
    <option value="Design">Design</option>
</select></p>

                <p>

                
                <label for="totalPrice">Total Price</label>
                <input type="text" id="totalPrice">
                
            </p>
                <input type="button" value="Confirm">

            </form>

            <p id="message"></p>

        </section>

        <aside class="order-summary">

            <h2>Order Summary</h2>

            <p class="summary-item">
                <span>Course:</span>
                <span id="summaryCourse">Not Selected</span>
            </p>

            <p class="summary-item">
                <span>Price:</span>
                <span id="summaryPrice">0 $</span>
            </p>

            <hr>

            <p class="summary-item total">
                <span>Total:</span>
                <span id="finalPrice">0 $</span>
            </p>

        </aside>

    </main>

 <?php include '../includes/footer.php';?>  