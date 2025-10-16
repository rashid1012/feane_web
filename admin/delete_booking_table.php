<?php
require '../DbConnection.php';

$deleteId = $_GET['delete-id'];
// print_r($deleteId); die();
$deleteQuery = "DELETE FROM booking_tables WHERE id='$deleteId'";

$response = mysqli_query($conn, $deleteQuery);
if ($response) {
    header("location:book_table_list.php?msg=delete-success");
} else {
    header("location:book_table_list.php?msg=delete-failed");
}
?>