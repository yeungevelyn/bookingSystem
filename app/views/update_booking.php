<html>
<head>
    <title>Edit Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2,h4 {
            text-align: center;
        }
        .top-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }
        input,select {
            padding: 10px;
            font-size: 14px;
            width: 180px;
        }

        #logout-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 12px;
            width: 70px;
            border: none;
        }

        input[type="text"] {
            padding: 8px;
        }

        input[type="submit"] {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
        
        }
    </style>
</head>
<body>  

 
 <!-- top section -->
<div class="top-bar">
     <h2>Edit Booking</h2>

    <a href="/assignment/public/bookingDashboard">
       Go Back to Booking Dashboard
    </a>

    <form method="POST" action="/assignment/public/logout">
        <input id="logout-btn" type="submit" value="Logout">
   </form>

</div>

<?php 
/** @var BookingInformation $booking */
/** @var array $locations */
?>
<form method="POST" action="/assignment/public/update">

    <input type="hidden" name="id" value="<?= $booking->getId()?>">
    <label for="location">Select Location:</label>
    <select id="location"  name="locationId" >
        <?php foreach ($locations as $location): ?>
        <option value="<?= $location->getId() ?>"
            <?= $location->getId() == $booking->getLocationId() ? 'selected' : '' ?>>
            <?= $location->getName() ?>
        </option>
        <?php endforeach; ?> 
    </select>

    <label for="date">Date: </label>
    <input type="date" id="date" name="sDate" 
           value="<?= htmlspecialchars($booking->getBookingDate()) ?>">

    <label for="time">Start Time:</label>
    <input type="time" id="time" name="sTime" 
           value="<?= htmlspecialchars($booking->getStartTime()) ?>">

    <label for="duration">Duration:</label>
    <select name="duration" id="duration">
        <?php for($i=1; $i<=12; $i++): ?>
                <option value="<?= $i ?>"
                    <?= $i == $booking->getDuration() ? 'selected' : '' ?>>
                    <?= $i ?> hour
                </option>
            <?php endfor; ?>
    </select>

    <?php if ($_SESSION['type'] === 0): ?>
        <label for="userId">Select Clients:</label>
        <select id="userId" name="userId">
            <?php /** @var array $users */ ?>       
            <?php foreach ($users as $user): ?>
                <option 
                    value="<?= $user->getUid() ?>"
                    <?= $user->getUid() == $booking->getUId() ? 'selected' : '' ?>>
                    <?= htmlspecialchars($user->getEmail()) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>
    

    <input type="submit" value="Save">
</form>

</body>