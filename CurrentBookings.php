<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Current bookings</title>
</head>
<body>
    <?php 
        include "checksession.php";
        checkUser();
        loginStatus(); 
        include "config.php";
        $DBC = mysqli_connect(DBHOST,DBUSER,DBPASSWORD,DBDATABASE);
        if(mysqli_connect_errno())
        {
            echo "Error:unable to connect to MYSQL ".mysqli_connect_error();
        }
        //echo "Connectted via " .mysqli_get_host_info($DBC);
        //mysqli_close($DBC);
        $query ="SELECT * From customer, room, bookings 
        Where bookings.customerID = customer.customerID
        and bookings.roomID = room.roomID
        ORDER BY BookingID";
        $result = mysqli_query($DBC, $query);
        $rowcount = mysqli_num_rows($result);
    ?>
    <h1>Current bookings</h1>
    <h2>
        <a href="MakeBooking.php">[Make a booking]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
    <table border="1">
        <thead>
            <tr>
                <th>Booking(room,dates)</th>
                <th>Customer</th>
                <th>Actions</th>
            </tr>
        </thread>
        <?php 
            if($rowcount > 0){
                while ($row = mysqli_fetch_assoc($result)){
                    $id = $row['BookingID'];
                    echo '<tr><td>' .$row['roomname']
                    . ', '.$row['CheckinDate']
                    . ', '.$row['CheckoutDate']
                    .'</td>';
                    echo '<td>'. $row['firstname']
                    . ', '.$row['lastname']
                    .'</td>';
                    echo '<td> 
                        <a href="BookingDetails.php?id=' .$id. '">[view]</a>';
                    echo 
                        '<a href="EditBooking.php?id=' .$id. '">[edit]</a>';
                    echo 
                        '<a href="EditAddReview.php?id=' .$id. '">[manage review]</a>';
                    echo 
                        '<a href="DeleteBooking.php?id=' .$id. '">[delete]</a>
                    </td>';

                    echo '</tr>'.PHP_EOL;
                }
            }else echo "<h2>No tickets found!</h2>";
            mysqli_free_result($result);
            mysqli_close($DBC);
        ?> 
    </table>
</body>
</html>