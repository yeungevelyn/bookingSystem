
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Administrator Dashboard</title>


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
        
        #edit-btn, #delete-btn, #logout-btn {
            padding: 6px 12px;
            width: 70px;
            border: none;
        }
        #edit-btn {
            background-color: #4caf98;
            color: white;
        }
        #delete-btn, #logout-btn{
            background-color: #f44336;
            color: white;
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

<h1>
    Welcome, <?php echo $_SESSION['firstName']; ?>!
</h1>

<!--top bar  first line-->
<div class="top-bar">

    <h2>Manage Locations</h2>

    <a href="/assignment/public/bookingDashboard">
        Manage Booking Sessions
    </a>

    <a href="/assignment/public/allClients">
        View clients
    </a>

    <a href="/assignment/public/addNewLocation">
        Add New Location
    </a>

    <form method="POST" action="/assignment/public/logout">
        <input id="logout-btn" type="submit" value="Logout">
   </form>
</div>

<!-- second line  -->
<div class="view-buttons">
    <form method="POST" action="/assignment/public/viewAvailableLocations">
        <input class="view-btn" type="submit" value="Check Available Studio Locations">
    </form>

    <form method="POST" action="/assignment/public/viewFullyBookedLocations">
        <input class="view-btn" type="submit" value="Check Fully Booked Studio Locations">
    </form>

    <form method="POST" action="/assignment/public/locationDashboard">
        <input class="view-btn" type="submit" value="View All Studio Locations">
    </form>
</div>

<!-- search bar -->
<form id="search-bar" action="/assignment/public/search" method="get">

    <label for="name">Location Name:</label>
    <input type="name" id="name" name="name" >

    <label for="description">Description:</label>
    <input type="description" id="description" name="description"  >

    <label for="studioNum">Studio Number:</label>
    <input type="text" id="studioNum" name="studioNum"  >

    <label for="cost">Cost Per Hour:</label>
    <input type="text" id="cost" name="cost"  >
    
    <input id="search-btn" type="submit" value="Search Now">
</form>

 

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
        <th>Location Name</th>
        <th>Description</th>
        <th>Studio Number</th>
        <th>Cost Per Hour</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    
    <?php 
        $index=1;
        /** @var array $locations */
        foreach ($locations as $location): ?>
    <tr>
        <td><?= htmlspecialchars($index++) ?></td>
        <td><?= htmlspecialchars($location->getName()) ?></td>
        <td><?= htmlspecialchars($location->getDescription()) ?></td>
        <td><?= htmlspecialchars($location->getStudioNum()) ?></td>
        <td>$<?= htmlspecialchars($location->getCostPerHour()) ?></td>
        <td>
            <form method="post" action="/assignment/public/editLocation">
                <input type="hidden" name="id" value="<?= $location->getId() ?>">
                <button type="submit" id="edit-btn">
                    Edit
                </button>
            </form>
         </td>
        <td>
            <form method="post" action="/assignment/public/deleteLocation">
                <input type="hidden" name="id" value="<?= $location->getId() ?>">
                <button type="submit" id="delete-btn">
                    Delete
                </button>
            </form>
        </td>
        
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>

