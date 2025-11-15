<?php
// Include database configuration
include "config.php";

// Get search parameters
$startDate = $_GET['startDate'];
$endDate = $_GET['endDate'];

// Create a new database connection
$DBC = new mysqli(DBHOST, DBUSER, DBPASSWORD, DBDATABASE);

// Check if the connection was successful
if ($DBC->connect_errno) {
    echo "Error: Unable to connect to MySQL. " . $DBC->connect_error;
    exit; // Stop processing the page further
}
// Prepare SQL query to search for available flights

$query ="SELECT * FROM room WHERE roomID 
NOT IN ( SELECT DISTINCT roomID FROM bookings WHERE CheckinDate <=? AND CheckoutDate >=?)";

// Prepare the statement
$stmt = mysqli_prepare($DBC, $query);

// Bind parameters
mysqli_stmt_bind_param($stmt, "ss", $endDate, $startDate); // Note the change in parameter positions

// Execute the query
mysqli_stmt_execute($stmt);

// Get the result set
$result = mysqli_stmt_get_result($stmt);

// Check if the query was successful
if ($result) {
    // Display search result
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['roomID'] . "</td>";
            echo "<td>" . $row['roomname'] . "</td>";
            echo "<td>" . $row['roomtype'] . "</td>";
            echo "<td>" . $row['beds'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "No available Rooms found for the selected date range.";
    }
} else {
    // Handle query error
    echo "Error executing the query: " . $DBC->error;
}

// Close the statement
mysqli_stmt_close($stmt);

// Close database connection
mysqli_close($DBC);
?>
