<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make A Booking</title>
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
                $( "#startDate" ).datepicker();
                $( "#endDate" ).datepicker();
            } );
        });
  </script>
</head>
<?php
include "checksession.php";
checkUser();
loginStatus(); 
include "config.php";
$DBC = mysqli_connect(DBHOST, DBUSER, DBPASSWORD, DBDATABASE);

if (mysqli_connect_errno()) {
  echo "Error: Unable to connect to MySQL. " . mysqli_connect_error();
  exit;
}

function cleanInput($data)
{
  return htmlspecialchars(stripslashes(trim($data)));
}

if(isset($_POST['submit']) and !empty($_POST['submit']) and ($_POST['submit'] =='Add')){
    $room = cleanInput($_POST['room']);
    $customer = cleanInput($_POST['customer']);
    $checkin = $_POST['cd'];
    $checkout = $_POST['cod'];
    $contact = cleanInput($_POST['contact']);
    $extras = cleanInput($_POST['extras']);
    $error = 0;
    $msg ="Error:";

    $in = new DateTime($checkin);
    $out = new DateTime($checkout);

    if( $in >= $out){
        $error++;
        $msg .= "The checkin date cannot be earlier or equal to the checkout date";
        $arr = '';
    }

  if($error == 0)
  {       
      $query ="INSERT INTO bookings (roomID, customerID, CheckinDate,
      CheckoutDate, ContactNumber, BookingExtra) VALUES (?,?,?,?,?,?)";
      $stmt = mysqli_prepare($DBC,$query);
      mysqli_stmt_bind_param($stmt,'iissss',$room,$customer,$checkin,$checkout,$contact,$extras);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);

      echo "<h5>Booking added successfully.</h5>";
  }else{
      echo "<h5>$msg</h5>" .PHP_EOL;
  }
}

$query = 'SELECT roomID, roomname, roomtype, beds FROM room ORDER BY roomID';
$result = mysqli_query($DBC, $query);
$rowcount = mysqli_num_rows($result);

$query1 = 'SELECT customerID, firstname, lastname, email FROM customer ORDER BY customerID';
$result1 = mysqli_query($DBC, $query1);
$rowcount1 = mysqli_num_rows($result1);
?>
<body>
    <h1>Make a booking</h1>
    <h2>
        <a href="CurrentBookings.php">[Return to the Booking listing]</a>
        <a href="index.php">[Return to the main page]</a>
    </h2>
    <form method="POST">
        <div>
            <label for="room">Room (name,type,beds):</label>
            <select name="room" id="room">
                <?php
                    if ($rowcount > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['roomID']; ?>
                        <option value="<?php echo $row['roomID']; ?>">
                        <?php echo $row['roomname'] . ' '
                            . $row['roomtype'] . ' '
                            . $row['beds']
                        ?>
                    </option>
                <?php }
                } else echo "<option>No Rooms found</option>";
                mysqli_free_result($result);
                ?>
            </select>
        </div>
        <br>
        <div>
            <label for="customer">Customers:</label>
            <select name="customer" id="customer">
            <?php
            if ($rowcount1 > 0) {
                while ($row = mysqli_fetch_assoc($result1)) {
                    $id = $row['customerID']; ?>
                    <option value="<?php echo $row['customerID']; ?>">
                        <?php echo $row['customerID'] . ' '
                            . $row['firstname'] . ' '
                            . $row['lastname'] . ' - '
                            . $row['email']
                        ?>
                    </option>
                <?php }
                } else echo "<option>No flights found</option>";
                mysqli_free_result($result1);
            ?>
            </select>
        </div>
        <p>
            <label for="cd">Checkin Date:</label>
            <input type="text" required id="cd" placeholder="yyyy-mm-dd" name="cd">
        </p>
        <p>
            <label for="cod">Checkout Date</label>
            <input type="text" required id="cod" placeholder="yyyy-mm-dd" name="cod">
        </p>
        <p>
            <label for="contact">Contact number:</label>
            <input type="tel" required placeholder="(###) ### ####" id="contact" name="contact"
            pattern="\(\d{3}\)\s\d{3}\s\d{4}">
        </p>
        <p>
            <label for="extras">Booking extras:</label>
            <textarea maxlength="300" cols="30" rows="6" id="extras" name="extras">Nothing</textarea>
        </p>
        <p>
            <input type="submit" name="submit" value="Add">
            <a href="CurrentBookings.php">[Cancel]</a>
        </p>    
    </form>
    <br>
    <br>
    <hr>
    <h3>Search for room availability</h3>
    <div>
        <form id="searchForm" method="get" name="searching">
            <label for="startDate">Start date:</label>
            <input type="text" id="startDate" name="startDate">
            <label for="endDate">End date:</label>
            <input type="text" id="endDate" name="endDate">
            <input type="submit" value="Search availability">
        </form>
        <br><br>
        <div class="row">
            <table id="availability" border="1">
                <thead>
                    <tr>
                        <th>Room #</th>
                        <th>Roomname</th>
                        <th>Room Type</th>
                        <th>Beds</th>              
                    </tr>
                </thead>
                <tbody id="result"></tbody>
            </table>
        </div>
    </div>    
<script>
$(document).ready(function(){
    $("#searchForm").submit(function(event) {
        event.preventDefault(); // Prevent default form submission
        var startDate = $("#startDate").val();
        var endDate = $("#endDate").val();
        
        if (startDate > endDate) {
            alert("From date cannot be later than To date.");
            return false; // Prevents further execution
        }
        searchTickets(); // Call searchTickets function
    });
});

function searchTickets(){
    var startDate = $("#startDate").val();
    var endDate = $("#endDate").val();

    $.ajax({
        url: "BookingSearch.php",
        method: "GET",
        data: {startDate: startDate, endDate: endDate},
        success: function(response) {
            $("#result").html(response);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
        }
    });
}
</script>
</body>
</html>