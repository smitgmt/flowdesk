<?php
include ('db_connect.php');

if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $delete_query = "DELETE FROM employee WHERE id = '$delete_id'";
    mysqli_query($conn, $delete_query);

    header("Location: ../Manager_Dashboard/All_Employee.php");
    exit();
}



$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;


$query = "SELECT * FROM employee LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);


$total_query = "SELECT COUNT(*) AS total FROM employee";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);


?>


