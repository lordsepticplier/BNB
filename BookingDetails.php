<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
</head>
<body>
    <h1>View booking</h1>
    <h2>
        <a href="CurrentBookings.php">[Return to the Booking listing]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
    <?php
    include "checksession.php";
    checkUser();
    loginStatus(); 
    include "config.php";
    $DBC = mysqli_connect(DBHOST, DBUSER, DBPASSWORD, DBDATABASE);

    if (mysqli_connect_errno()) {
        echo "Error:Unable to connect to MySql." . mysqli_connect_error();
        exit; //stop processing the page further.
    }

    //check if id exists
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id = $_GET['id'];
        if (empty($id) or !is_numeric($id)){
            echo "<h2>Invalid ID</h2>";
            exit;
        }
    }
    $query = "SELECT * FROM bookings INNER JOIN room ON bookings.roomID= room.roomID WHERE BookingID=" .$id;
    $result = mysqli_query($DBC, $query);
    $rowcount = mysqli_num_rows($result);
    ?>
    <?php
    if ($rowcount > 0) {      
          echo "<fieldset><legend>Room Detail #$id</legend><dl>";
        $row = mysqli_fetch_assoc($result);
        $id = $row['BookingID'];

        echo "<dt>Room name: </dt><dd>" . $row['roomname'] . "</dd>" . PHP_EOL;
        echo "<dt>Checkin date: </dt><dd>" . $row['CheckinDate'] . "</dd>" . PHP_EOL;
        echo "<dt>Checkout date: </dt><dd>" . $row['CheckoutDate'] . "</dd>" . PHP_EOL;
        echo "<dt>Contact number: </dt><dd>" . $row['ContactNumber'] . "</dd>" . PHP_EOL;
        echo "<dt>Extras: </dt><dd>" . $row['BookingExtra'] . "</dd>" . PHP_EOL;
        echo "<dt>Room review: </dt><dd>" . $row['RoomReview'] . "</dd>" . PHP_EOL;
        echo '</dl></fieldset>' . PHP_EOL;
    ?>
    <?php
    } else echo "<h5>No ticket found! Possbily deleted!</h5>";
    mysqli_free_result($result);
    mysqli_close($DBC);
    ?>
</body>
</html>