<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit booking</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script>
        $(document).ready(function () {
            $.datepicker.setDefaults({
                dateFormat: 'yy-mm-dd',
                numberOfMonths: 2,
                changeMonth: true
            });
            $( function() {
                $( "#cd" ).datepicker();
                $( "#cod" ).datepicker();
            } );
        }) 
  </script>
</head>
<?php
include "checksession.php";
checkUser();
loginStatus(); 
include "config.php";
$DBC = mysqli_connect(DBHOST, DBUSER, DBPASSWORD, DBDATABASE);
if (mysqli_connect_errno()) {
    echo "Error:Unable to connect to MySQL." . mysqli_connect_error();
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

if(isset($_POST['submit']) and !empty($_POST['submit']) and ($_POST['submit'] =='Update')){
    $room = cleanInput($_POST['room']);
    $checkin = $_POST['cd'];
    $checkout = $_POST['cod'];
    $contact = cleanInput($_POST['contact']);
    $extras = cleanInput($_POST['extras']);
    $review = cleanInput($_POST['review']);
    $id = cleanInput($_POST['id']);

    $upd = "UPDATE bookings SET roomID=?, CheckinDate=?, CheckoutDate=?, ContactNumber=?, BookingExtra=?, RoomReview=? WHERE BookingID=?";
    $stmt = mysqli_prepare($DBC,$upd);
    mysqli_stmt_bind_param($stmt, 'isssssi', $room, $checkin, $checkout, $contact, $extras, $review, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<h2>Edited Booking</h2>";
}
$query = "SELECT * FROM bookings INNER JOIN room ON bookings.roomID= room.roomID WHERE BookingID=" .$id;
$result = mysqli_query($DBC,$query);
$rowcount = mysqli_num_rows($result);
$row = mysqli_fetch_assoc($result);
$rquery = "SELECT roomID, roomname, roomtype, beds FROM room ORDER BY roomID";
$rresult = mysqli_query($DBC,$rquery);
$rrowcount = mysqli_num_rows($rresult);
?>
<body>
    <h1>Edit a booking</h1>
    <h2>
        <a href="CurrentBookings.php">[Return to the Booking listing]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
    <form action="EditBooking.php" method="POST">
        <p>
            <label for="room">Room (name,type,beds):</label>
            <select name="room" id="room">
                <?php
                    if ($rrowcount > 0) {?>
                        <option value="<?php echo $row['roomID'];?>">
                            <?php 
                                echo $row['roomname'] ." "
                                .$row["roomtype"] . " "
                                .$row["beds"] . " "
                            ?>
                        </option>
                    <?php
                        while ($rrow = mysqli_fetch_assoc($rresult)) {
                            $id = $rrow['roomID']; ?>
                            <option value="<?php echo $rrow['roomID']; ?>">
                                <?php echo $rrow['roomname'] . ' '
                                    . $rrow['roomtype'] . ' '
                                   . $rrow['beds']. " "

                                ?>
                            </option>
                    <?php }
                    } else echo "<option>No Rooms Found</option>";
                    mysqli_free_result($rresult);
                    ?>
            </select>
        </p>
        <p>
            <input type="hidden" name="id" value="<?php echo $id;?>" >
        </p>
        <p>
            <label for="cd">Checkin Date:</label>
            <input type="text" required id="cd" placeholder="yyyy-mm-dd" name="cd"
            value="<?php echo $row['CheckinDate'];?>" >
        </p>
        <p>
            <label for="cod">Checkout Date</label>
            <input type="text" required id="cod" placeholder="yyyy-mm-dd" name="cod"
            value="<?php echo $row['CheckoutDate'];?>" >
        </p>
        <p>
            <label for="contact">Contact number:</label>
            <input type="tel" required placeholder="(###) ### ####" id="contact" name="contact"
            pattern="\(\d{3}\)\s\d{3}\s\d{4}" value="<?php echo $row['ContactNumber'];?>" >
        </p>
        <p>
            <label for="extras">Booking extras:</label>
            <textarea maxlength="300" cols="30" rows="6" id="extras" name="extras"><?php echo $row['BookingExtra'];?></textarea>
        </p>
        <p>
            <label for="review">Room review:</label>
            <textarea maxlength="300" cols="30" rows="6" id="review" name="review"><?php echo $row['RoomReview'];?></textarea>
        </p>
        <p>
            <input type="submit" name="submit" value="Update">
            <a href="CurrentBookings.php">[Cancel]</a>
        </p>    
    </form>
    <?php
    mysqli_free_result($result);
    mysqli_close($DBC);
    ?>
</body>
</html>