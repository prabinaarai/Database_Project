<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student (Oracle)</title>
    <link rel="stylesheet" href="style.css"> <!-- Reusing the same CSS -->
</head>
<body>
    <div class="container">
        <h1> Add Student Details </h1>

        <?php
        if (isset($_GET['status'])) {
            echo '<p class="message ' . $_GET['status'] . '">Student ' . ($_GET['status'] == 'success' ? 'added successfully!' : 'failed to add.') . '</p>';
        }
        ?>

        <form action="add_student_oracle.php" method="POST">
            <!-- The HTML form is exactly the same as the previous example -->
            <div class="form-group"><label for="full_name">Full Name:</label><input type="text" id="full_name" name="full_name" required></div>
            <div class="form-group"><label for="email">Email:</label><input type="email" id="email" name="email" required></div>
            <div class="form-group"><label for="phone">Phone:</label><input type="text" id="phone" name="phone" required></div>
            <div class="form-group"><label>Gender:</label><input type="radio" id="male" name="gender" value="Male" checked> <label for="male">Male</label> <input type="radio" id="female" name="gender" value="Female"> <label for="female">Female</label></div>
            <div class="form-group"><label for="dob">Date of Birth:</label><input type="date" id="dob" name="date_of_birth" required></div>
            <div class="form-buttons"><button type="submit" name="create">CREATE</button><button type="reset">CLEAR</button></div>
        </form>
        <div class="navigation-links"><a href="add_payment_oracle.php">Go to Add Payment</a> | <a href="view_payments_oracle.php">Go to View Payments</a></div>
    </div>
</body>
</html>

<?php
if (isset($_POST['create'])) {
    require 'db_oracle.php';

    // SQL command to call the stored procedure
    $sql = 'BEGIN add_student_sp(:full_name, :email, :phone, :gender, :dob); END;';

    // Parse the command
    $stmt = oci_parse($conn, $sql);

    // Bind the PHP variables to the Oracle placeholders
    oci_bind_by_name($stmt, ':full_name', $_POST['full_name']);
    oci_bind_by_name($stmt, ':email', $_POST['email']);
    oci_bind_by_name($stmt, ':phone', $_POST['phone']);
    oci_bind_by_name($stmt, ':gender', $_POST['gender']);
    oci_bind_by_name($stmt, ':dob', $_POST['date_of_birth']);

    // Execute the statement
    $result = oci_execute($stmt);

    if ($result) {
    header("Location: add_student_oracle.php?status=success");
} else {
    // ---- START OF CHANGES ----
    echo "<h1>Error Adding Student</h1>";
    $e = oci_error($stmt); // Get the error from the statement execution
    echo "<pre>";
    print_r($e);
    echo "</pre>";
    die(); // Stop the script here to see the error
    // ---- END OF CHANGES ----
}

    oci_free_statement($stmt);
    oci_close($conn);
}
?>