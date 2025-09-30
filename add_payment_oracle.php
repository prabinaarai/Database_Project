<?php require 'db_oracle.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Payment (Oracle)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" >
        <h1> Add Payment Details </h1>
        
        <?php
        if (isset($_GET['status'])) {
            echo '<p class="message ' . $_GET['status'] . '">Payment ' . ($_GET['status'] == 'success' ? 'added!' : 'failed!') . '</p>';
        }
        ?>

        <form action="add_payment_oracle.php" method="POST">
            <div class="form-group">
                <label for="student">Choose Student:</label>
                <select id="student" name="student_id" required>
                    <option value="">-- Select a Student --</option>
                    <?php
                        // Fetch students for the dropdown
                        $stmt_students = oci_parse($conn, "SELECT student_id, full_name FROM students ORDER BY full_name");
                        oci_execute($stmt_students);
                        while ($row = oci_fetch_assoc($stmt_students)) {
                            echo "<option value='{$row['STUDENT_ID']}'>{$row['FULL_NAME']} (ID: {$row['STUDENT_ID']})</option>";
                        }
                        oci_free_statement($stmt_students);
                    ?>
                </select>
            </div>
            <!-- The rest of the form is the same -->
            <div class="form-group"><label for="amount">Amount:</label><input type="number" step="0.01" id="amount" name="amount" required></div>
            <div class="form-group"><label for="change_number">Change Number:</label><input type="text" id="change_number" name="change_number"></div>
            <div class="form-buttons"><button type="submit" name="submit">SUBMIT</button><button type="reset">CLEAR</button></div>
        </form>
         <div class="navigation-links"><a href="add_student_oracle.php">Go to Add Student</a> | <a href="view_payments_oracle.php">Go to View Payments</a></div>
    </div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $sql = 'BEGIN add_payment_sp(:student_id, :amount, :change_number); END;';
    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ':student_id', $_POST['student_id']);
    oci_bind_by_name($stmt, ':amount', $_POST['amount']);
    oci_bind_by_name($stmt, ':change_number', $_POST['change_number']);

    if (oci_execute($stmt)) {
        header("Location: add_payment_oracle.php?status=success");
    } else {
        header("Location: add_payment_oracle.php?status=error");
    }

    oci_free_statement($stmt);
    oci_close($conn);
}
?>