<html>
<head>
    <title>Edit Location</title>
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
            padding: 6px 12px;
            width: 70px;
            border: none;
            background-color: #f44336;
            color: white;
            }
    </style>
</head>
<body>  
 <h2>Edit Location</h2>
 
 <!-- top section -->
<div class="top-bar">
    <h2>Manage Locations</h2>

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

<form method="POST" action="/assignment/public/save">
    <?php /** @var Location $location */ ?>
    <input type="hidden" name="id" value="<?= $location->getId()?>">

    <label>Name</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($location->getName()) ?>">

    <label>Description</label>
    <input type="text" name="description"
           value="<?= htmlspecialchars($location->getDescription()) ?>">

    <label>Studio Num</label>
    <input type="text" name="studio_num"
           value="<?= htmlspecialchars($location->getStudioNum()) ?>">

    <label>Cost</label>
    <input type="text" name="cost_per_hour"
           value="<?= htmlspecialchars($location->getCostPerHour()) ?>">

    <input type="submit" value="Save">
</form>

</body>