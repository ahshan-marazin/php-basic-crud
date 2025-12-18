<?php
include 'database.php';
$delete_id = $_GET['delete_id'];
echo $delete_id;
$sql = "DELETE FROM basic_crud WHERE id=$delete_id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header('Location: show.php');
    echo "Record deleted successfully.";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}


?>