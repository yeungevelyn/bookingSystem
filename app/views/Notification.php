<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking detail</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h1{
            text-align: center;
        }

        .top-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-bottom: 20px;
        }

        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 80%;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

         th {
            background-color: #f2f2f2;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }   
    </style>
</head>
<body>  
<h1>Book Successfully, <?= $_SESSION['firstName']; ?>!</h1>

<!-- top section -->
<div class="top-bar">
   
    <a href="/assignment/public/bookingDashboard">
       Go Back to Booking Dashboard
    </a>
    <?php
     if($_SESSION['type']===0){
        echo ' <a href="/assignment/public/locationDashboard">Go Back to Admin Dashboard </a>';
     }else{
        echo '<a href="/assignment/public/history"> View Booking History </a>';
     }
    
    ?>
   
    
    <a href="/assignment/public/addNewBooking">
        Add New Booking
    </a>
</div>

<?php 
/** @var BookingInformation $book */
/** @var float $cost */
?>

<!-- booke details -->
<table>
    <tr>
        <th>Location</th>
        <th>Booking Date</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th>Duration</th>
        <th>Cost</th>
    </tr>
        <td><?= htmlspecialchars($book->getLocationName()) ?></td>
        <td><?= htmlspecialchars($book->getBookingDate()) ?></td>
        <td><?= htmlspecialchars($book->getStartTime()) ?></td>
        <td><?= htmlspecialchars($book->getEndTime()) ?></td>
        <td><?= htmlspecialchars($book->getDuration()) ?></td>
        <td><?= htmlspecialchars($cost) ?></td>     
    </tr>

</table>



</body>
</html>
