<html>
    <head>
        <title>View Clients</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 40px;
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
            #logout-btn {
            padding: 6px 12px;
            width: 70px;
            border: none;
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

        </style>
    </head>
    <body>

    <!--top bar -->
        <div class="top-bar">

            <h2>Registered Clients</h2>

            <a href="/assignment/public/locationDashboard">
                Manage Locations
            </a>
             <a href="/assignment/public/bookingDashboard">
                Manage Booking Sessions
            </a>

            <form method="POST" action="/assignment/public/logout">
                <input id="logout-btn" type="submit" value="Logout">
            </form>
        </div>
    <!-- top bar second line -->
        <div class="view-buttons">
            <form method="POST" action="/assignment/public/activeBookingClients">
                <input class="view-btn" type="submit" value="Check Clients Who Are Currently Using A Studio">
            </form>
             <form method="POST" action="/assignment/public/allClients">
                <input class="view-btn" type="submit" value="View All Clients">
            </form>
    </div>

        <!-- table -->
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>

            </tr>
        
            <?php 
                $index=1;
                /** @var array $users */
                foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($index++) ?></td>
                <td><?= htmlspecialchars($user->getFirstName()) ?></td>
                <td><?= htmlspecialchars($user->getLastName()) ?></td>
                <td><?= htmlspecialchars($user->getEmail()) ?></td>
                <td><?= htmlspecialchars($user->getPhone()) ?></td>
                
            </tr>
            <?php endforeach; ?>
        </table>


    </body>
</html>