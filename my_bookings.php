<?php
session_start();
include 'config/db.php';

// check login
if(!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['user_email'];

// get user bookings
$sql = "SELECT * FROM bookings WHERE email='" . mysqli_real_escape_string($conn, $email) . "' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">My Bookings</h2>

<div style="width:80%; margin:auto;">
<?php if(mysqli_num_rows($result) > 0) { ?>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="booking-card">

            <h3><?php echo $row['package']; ?></h3>

            <p><b>Name:</b> <?php echo $row['user_name']; ?></p>
            <p><b>Email:</b> <?php echo $row['email']; ?></p>
            <p><b>Date:</b> <?php echo $row['created_at']; ?></p>
            <p><b>Destination:</b> <?php echo $row['destination']; ?></p>


            <p><b>Status:</b> 
                <span style="color:green;">
                    <?php echo $row['status'] ?? 'Pending'; ?>
                </span>
            </p>

            <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" 
               style="background:red; color:white; padding:8px 12px; text-decoration:none; border-radius:5px;">
               Cancel Booking
            </a>

        </div>

    <?php } ?>

<?php } else { ?>

    <p style="text-align:center;">No bookings found.</p>

<?php } ?>
</div>

</body>
</html>