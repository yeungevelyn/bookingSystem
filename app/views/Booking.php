<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking Dashboard</title>
    <script src="/assets/js/studio.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1, h4{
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
                
        #edit-btn, #delete-btn,#logout-btn{
            padding: 6px 12px;
            width: 70px;
            border: none;
        }
        #edit-btn {
            background-color: #4caf98;
            color: white;
        }
        #delete-btn,#logout-btn {
            background-color: #f44336;
            color: white;
        }
  
        
    </style>
</head>
<body>  
<h1>Welcome, <?php echo $_SESSION['firstName']; ?>!</h1>
<!-- top section -->
<div class="top-bar">
    <?php if ($_SESSION['type']===0) {
        echo "<h2>Manage Booking</h2>";
        echo '<a href="/assignment/public/locationDashboard" > Manage Locations</a>';  
        echo '<a href="/assignment/public/allClients" > View Clients</a>';
    }else{
        echo "<h2>Booking Studios</h2>";
        echo '<a href="/assignment/public/history"> View Booking History </a>';
    }
    ?>
   

    <a href="/assignment/public/addNewBooking">
        Add New Booking
    </a>

   <form method="POST" action="/assignment/public/logout">
        <input id="logout-btn" type="submit" value="Logout">
   </form>
</div>




<!-- success msg -->
<?php
if (isset($_SESSION['message'])) {
    $msg = $_SESSION['message'];
    echo "<h4> $msg</h4>";
    unset($_SESSION['message']);
}
?>

<!-- table -->
<table>
    <tr>
        <th>ID</th>
        <th>Location</th>
        <th>Booking Date</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th>Duration</th>
         <?php if($_SESSION['type']===0){?>
            <th>Booked By</th>
        <?php }?>
        <th>Edit</th>
        <th>Delete</th>
    </tr>


    <?php 
        $index =1;
        /** @var array $booking */
        foreach ($booking as $item): ?>
    <tr>
        <td><?= htmlspecialchars($index++) ?></td>
        <td><?= htmlspecialchars($item->getLocationName()) ?></td>
        <td><?= htmlspecialchars($item->getBookingDate()) ?></td>
        <td><?= htmlspecialchars($item->getStartTime()) ?></td>
        <td><?= htmlspecialchars($item->getEndTime()) ?></td>
        <td><?= htmlspecialchars($item->getDuration()) ?>hr</td>
        <?php if($_SESSION['type']===0){?>
            <td><?= htmlspecialchars($item->getEmail()) ?>hr</td>
        <?php }?>

        <td>
            <form method="post" action="/assignment/public/updateBooking">
                <input type="hidden" name="id" value="<?= $item->getId() ?>">
                <button type="submit" id="edit-btn">
                    Edit
                </button>
            </form>
         </td>
        <td>
            <form method="post" action="/assignment/public/cancelBooking">
                <input type="hidden" name="id" value="<?= $item->getId() ?>">
                <button type="submit" id="delete-btn">
                    Delete
                </button>
            </form>
        </td>
        
    </tr>
    <?php endforeach; ?>
</table>
<script src="../../public/assets/js/search.js"></script>
</body>
</html>
