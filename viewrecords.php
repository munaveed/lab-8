<?php
// viewrecords.php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';
?>

<h1 class="mt-4">Client Records</h1>

<?php
// Construct a SQL SELECT query
$sql = "SELECT * FROM client_info WHERE 1";

// Execute the query
$result = mysqli_query($conn, $sql);

// Display all the records
if($result){
    if(mysqli_num_rows($result) > 0){ // Check if there are any rows
        // Display results in a Bootstrap table
        echo '<table class="table table-striped table-hover mt-4">';
        echo '<thead class="table-dark"><tr><th>ID</th><th>Email</th><th>Address</th><th>City</th><th>Province</th><th>Postal Code</th></tr></thead>';
        echo '<tbody>';
        
        while($row = mysqli_fetch_assoc($result)){ // Fetch one row at a time
            echo '<tr>';
            echo '<td>' . $row["client_id"] . '</td>';
            echo '<td>' . $row["email"] . '</td>';
            echo '<td>' . $row["address"] . '</td>';
            echo '<td>' . $row["city"] . '</td>';
            echo '<td>' . $row["province"] . '</td>';
            // CRITICAL CHECK: Using straight double quotes for the array key
            echo '<td>' . $row["postalcode"] . '</td>'; 
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    }
    else{
        echo "<div class='alert alert-info'>No records found</div>";
    }
}
else{                           
    // This will display the exact MySQL error if the connection worked but the query failed
    echo "<div class='alert alert-danger'>Error executing query: " . mysqli_error($conn) . "</div>";
}

// Ensure $result is freed if it was successfully created
if ($result) {
    mysqli_free_result($result);
}
?>

<a href="index.php" class="btn btn-secondary mt-3">Go Back to Home</a>

<?php
require_once './includes/footer.php';
?>