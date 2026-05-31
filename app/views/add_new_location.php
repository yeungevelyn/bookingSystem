<html>
<head>
    <title>Add New Location</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2,h4{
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

        input[type="text"] {
            padding: 8px;
        }

        input[type="submit"] {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
         
        }

        #logout-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 12px;
            width: 70px;
            border: none;
        }
        
    </style>
</head>
<body>  
 <!-- top section -->
<div class="top-bar">
    <h2>Add New Location</h2>

    <a href="/assignment/public/locationDashboard">
       Go Back to Admin Dashboard
    </a>

    <a href="/assignment/public/bookingDashboard">
        Manage Booking Sessions
    </a>

    <form method="POST" action="/assignment/public/logout">
        <input id="logout-btn" type="submit" value="Logout">
   </form>

</div>

<form method="POST" action="/assignment/public/addNewLocation">
    
    <label for="location">Location Name:</label>
    <input type="text" id="location" name="location" value="<?= $location['location'] ?? '' ?>">

    <label for="description">Description:</label>
    <input type="text" id="description" name="description"  value="<?= $location['description'] ?? '' ?>">

    <label for="studio_num">Studio Number:</label>
    <input type="text" id="studio_num" name="studio_num"  value="<?= $location['studio_num'] ?? '' ?>">

    <label for="cost_per_hour">Cost Per Hour:</label>
    <input type="text" id="cost_per_hour" name="cost_per_hour"  value="<?= $location['cost_per_hour'] ?? '' ?>">

    <input type="submit" value="Create Now">
</form>
<h4>Please note: If you submit, location name will not can be changed!</h4>
</body>