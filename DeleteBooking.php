<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Booking</title>
</head>
<body>
    <h1>Booking preview before deletion</h1>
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
        exit;
    }

    function cleanInput($data)
    {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id = $_GET['id'];
        if (empty($id) or !is_numeric($id)){
            echo "<h2>Invalid ID</h2>";
            exit;
        }
    }
    
    if (isset($_POST['submit']) and !empty($_POST['submit']) and ($_POST['submit'] == 'Delete')) {
        $error = 0;
        $msg = "Error:";

        if (isset($_POST['id']) and !empty($_POST['id']) and is_integer(intval($_POST['id']))) {
            $id = cleanInput($_POST['id']);
        } else {
            $error++;
            $msg .= 'Invalid Ticket ID';
            $id = 0;       
        }

        if ($error == 0 and $id > 0) {
            $del = "DELETE FROM bookings WHERE BookingID=?";
            $stmt = mysqli_prepare($DBC,$del);
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            echo "<h2>Booking Deleted</h2>";
        } else {
            echo "<h5>$msg</h5>" . PHP_EOL;
        }
    }
    $query = "SELECT * FROM bookings INNER JOIN room ON bookings.roomID= room.roomID WHERE BookingID=" .$id;
    $result = mysqli_query($DBC, $query);
    $rowcount = mysqli_num_rows($result);
    ?>
    <?php
    if ($rowcount > 0) {       
          echo "<fieldset><legend>Booking Detail #$id</legend><dl>";
        $row = mysqli_fetch_assoc($result);
        $id = $row['BookingID'];

        echo "<dt>Room name: </dt><dd>" . $row['roomname'] . "</dd>" . PHP_EOL;
        echo "<dt>Checkin date: </dt><dd>" . $row['CheckinDate'] . "</dd>" . PHP_EOL;
        echo "<dt>Checkout date: </dt><dd>" . $row['CheckoutDate'] . "</dd>" . PHP_EOL;
        echo '</dl></fieldset>' . PHP_EOL;
    ?>
        <form method="POST" action="DeleteBooking.php">
            <h4>Are you sure you want to delete this Booking?</h4>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="submit" name="submit" value="Delete">
            <a href="CurrentBookings.php">Cancel</a>
        </form>
    <?php
    } else echo "<h5>No Booking found! Possbily deleted!</h5>";
    mysqli_free_result($result);
    mysqli_close($DBC);
    ?>
</body>
</html>