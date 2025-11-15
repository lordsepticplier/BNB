<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit/add room review</title>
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
    $review = cleanInput($_POST['review']);
    $id = cleanInput($_POST['id']);

    $upd = "UPDATE bookings SET RoomReview=? WHERE BookingID=?";
    $stmt = mysqli_prepare($DBC,$upd);
    mysqli_stmt_bind_param($stmt, 'si', $review, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<h2>Edited review</h2>";
}

$query = "SELECT RoomReview FROM bookings WHERE BookingID=" .$id;
$result = mysqli_query($DBC,$query);
$rowcount = mysqli_num_rows($result);
$row = mysqli_fetch_assoc($result);
?>

<body>
    <h1>Add or Update Review</h1>
    <h2>
        <a href="CurrentBookings.php">[Return to the Booking listing]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
    <form action="EditAddReview.php" method="POST">
        <p>
            <input type="hidden" name="id" value="<?php echo $id;?>" >
        </p>
        <div>
            <label for="reviews">Room review:</label>
            <textarea maxlength="300" cols="30" rows="6" id="review" name="review"><?php echo $row['RoomReview'];?></textarea>
        </div>
        <br>
        <div>
            <input type="submit" name="submit" value="Update">
        </div>
    </form>
    <?php
    mysqli_free_result($result);
    mysqli_close($DBC);
    ?>
</body>
</html>