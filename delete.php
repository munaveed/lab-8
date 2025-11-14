<?php
// delete.php
$title = 'Delete Record Action';
require_once './includes/header.php';
require_once './db/conn.php'; 

echo "<h1 class='mt-4'>Delete Record Result</h1>";

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $id_to_delete = $_POST['id_to_delete']; 

    $id_to_delete = mysqli_real_escape_string($conn, $id_to_delete);

    $sql = "DELETE FROM client_info WHERE client_id = '$id_to_delete'"; 

    if (mysqli_query($conn, $sql)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "<div class='alert alert-success'>Record with ID **$id_to_delete** deleted successfully!</div>";
        } else {
            echo "<div class='alert alert-warning'>No record found with ID **$id_to_delete**. Nothing was deleted.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Error deleting record: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="mt-3">
    <a href="viewrecords.php" class="btn btn-info">View Records</a>
    <a href="index.php" class="btn btn-secondary">Go Back to Home</a>
</div>

<?php
require_once './includes/footer.php';
?>