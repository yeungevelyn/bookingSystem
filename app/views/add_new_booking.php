<html>
<head>
    <title>Add New Booking Session</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
         h2 {
            text-align: center;
        }
        .top-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-bottom: 20px;
        }

        .submit-btn{
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;   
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
        
        #logout-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 12px;
            width: 70px;
            border: none;
        }
        .view-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 25px 0;
        }
        .view-btn {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            background-color: #4caf50;
            color: white;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }

        .view-btn:hover {
            background-color: #45a049;
        }
        
   
        #search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            padding: 10px;
        }

        #add {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 25px;
            margin: 35px auto;
           
        }
        #add input, #add select {
            padding: 10px;
        
    }
        
    </style>
</head>
<body>  
 <!-- top section -->
<div class="top-bar">
    <h2>Add New Session</h2>

    <a href="/assignment/public/bookingDashboard">
       Go Back to Booking Dashboard
    </a>
    <?php if($_SESSION['type']===0){?>
        <a href="/assignment/public/locationDashboard">Go Back to Admin Dashboard</a>
       <?php }?>
        
    <form method="POST" action="/assignment/public/logout">
        <input id="logout-btn" type="submit" value="Logout">
   </form>
    
</div>
<!-- seconde line -->
  <?php if($_SESSION['type']===1):?>
    <div class="view-buttons">
        <form method="POST" action="/assignment/public/viewAvailableLocations">
            <input class="view-btn" type="submit" value="Check Available Studio Locations">
        </form>
        <form method="GET" action="/assignment/public/addNewBooking">
            <input class="view-btn" type="submit" value="View All Studio Locations">
        </form>
        
    </div>
<?php endif; ?>

<!-- search bar -->
<form id="search-bar" action="/assignment/public/search" method="get">

    <label for="name">Location Name:</label>
    <input type="text" id="name" name="name" >

    <label for="description">Description:</label>
    <input type="text" id="description" name="description"  >

    <label for="studioNum">Studio Number:</label>
    <input type="text" id="studioNum" name="studioNum"  >

    <label for="cost">Cost Per Hour:</label>
    <input type="text" id="cost" name="cost"  >
    
    <input class="submit-btn" type="submit" value="Search Now">
</form>


<!-- table -->
<table>
    <tr>
  
        <th>Location Name</th>
        <th>Description</th>
        <th>Studio Number</th>
        <th>Cost Per Hour</th>
    </tr>
    
    <?php  /** @var array $locations */
        foreach ($locations as $location): ?>
    <tr>
        <td><?= htmlspecialchars($location->getName()) ?></td>
        <td><?= htmlspecialchars($location->getDescription()) ?></td>
        <td><?= htmlspecialchars($location->getStudioNum()) ?></td>
        <td>$<?= htmlspecialchars($location->getCostPerHour()) ?></td>
    
    </tr>
    <?php endforeach; ?>
</table>


<form id="add" method="POST" action="/assignment/public/addNewBooking">
    <label for="location">Select Location:</label>
    <select id="location"  name="locationId" >
        <?php
            foreach ($locations as $location): 
        ?>
        <option value="<?= $location->getId() ?>" 
            <?= isset($booking['locationId']) && $location->getId() == $booking['locationId'] ? 'selected' : '' ?>>   
            <?= $location->getName() ?>
        </option>
        <?php endforeach; ?> 
    </select>
    
   <label for="date">Select Date:</label>
    <input type="date" id="date" name="sDate" value="<?= $booking['sDate'] ?? '' ?>">

    <label for="time">Select Start Time:</label>
    <input type="time" id="time" name="sTime"  value="<?= $booking['sTime'] ?? '' ?>"   >

    <label for="duration">Select Duration:</label>
    <select name="duration" id="duration">
        <?php for($i=1; $i<=12; $i++): ?>
                <option value="<?= $i ?>"
                    <?= isset($booking['duration']) && $i == $booking['duration'] ? 'selected' : '' ?>>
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
                <?= isset($booking['userId']) && $user->getUid() == $booking['userId'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($user->getEmail()) ?>
            </option>
        <?php endforeach; ?>
    </select>
<?php endif; ?>
    
       
    

<input type="submit" class="submit-btn" value="Create Now">
</form>
</body>