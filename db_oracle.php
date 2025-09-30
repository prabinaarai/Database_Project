<?php
// Oracle Database connection details
$DB_USERNAME = "oic_bca";
$DB_PASSWORD = "oic_bca";
// TNS Connection String. For a local XE database, this is often the format.
// You might need to adjust "localhost", "1521", and "XEPDB1" or "XE" based on your setup.
$DB_TNS = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=localhost)(PORT=1521))(CONNECT_DATA=(SERVICE_NAME=XEPDB1)))";

// Establish connection
$conn = oci_connect($DB_USERNAME, $DB_PASSWORD, $DB_TNS);

if (!$conn) {
    $e = oci_error();
    trigger_error(htmlentities($e['message'], ENT_QUOTES), E_USER_ERROR);
}
?>
