<?php
require 'db_oracle.php';

$search_id = isset($_GET['search_id']) && is_numeric($_GET['search_id']) ? (int)$_GET['search_id'] : null;

// SQL to call the function and get the cursor back
$sql = 'BEGIN :cursor := get_payments_fn(:p_search_id); END;';

$stmt = oci_parse($conn, $sql);

// Create a new cursor resource
$cursor = oci_new_cursor($conn);

// Bind the PHP variables and the cursor
oci_bind_by_name($stmt, ':p_search_id', $search_id);
oci_bind_by_name($stmt, ':cursor', $cursor, -1, OCI_B_CURSOR);

// Execute the PL/SQL block
oci_execute($stmt);

// Execute the cursor
oci_execute($cursor); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Payments (Oracle)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <h1> View Payment Details </h1>

        <form action="view_payments_oracle.php" method="GET" class="search-form">
            <input type="text" name="search_id" placeholder="Search by Student ID" value="<?= htmlspecialchars($search_id ?? '') ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Paid Date</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $rowCount = 0;
                // Fetch rows from the cursor
                while ($row = oci_fetch_assoc($cursor)): 
                    $rowCount++;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['STUDENT_ID']) ?></td>
                        <td><?= htmlspecialchars($row['FULL_NAME']) ?></td>
                        <td><?= htmlspecialchars($row['PAID_DATE']) ?></td>
                        <td><?= htmlspecialchars($row['AMOUNT']) ?></td>
                    </tr>
                <?php endwhile; ?>
                
                <?php if ($rowCount === 0): ?>
                    <tr><td colspan="4">No payment records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- Note: Pagination is more complex with cursors and is omitted here for clarity.
             You would typically use ROWNUM or OFFSET/FETCH in the Oracle query itself. -->

         <div class="navigation-links"><a href="add_student_oracle.php">Go to Add Student</a> | <a href="add_payment_oracle.php">Go to Add Payment</a></div>
    </div>
</body>
</html>
<?php
oci_free_statement($cursor);
oci_free_statement($stmt);
oci_close($conn);
?>