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

        #search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            padding:5px;
        }
 
        #logout-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 12px;
            width: 70px;
            border: none;
        }

        #search-btn{
            background-color: #007bff;
            color: white;
            width: 100px;
            border: none;
            padding:5px;
        }
        
    </style>
</head>
<body>  
<h1>Welcome, <?php echo $_SESSION['firstName']; ?>!</h1>
<!-- top section -->
<div class="top-bar">
    <h2>Booking Studios</h2>

    <a href="/assignment/public/bookingDashboard">
       Go Back to Booking Dashboard
    </a>

    <a href="/assignment/public/addNewBooking">
        Add New Booking
    </a>

    <form method="POST" action="/assignment/public/logout">
        <input id="logout-btn" type="submit" value="Logout">
   </form>
</div>


<!-- table -->
<table>
    <tr>
        <th>ID</th>
        <th>Location</th>
        <th>Booking Date</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th>Duration</th>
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
      
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
