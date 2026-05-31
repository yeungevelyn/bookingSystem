<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register Successfully</title>
    <style>
    body {
        text-align: center;
        margin-top: 100px;
        font-family: Arial, sans-serif;
    }
    </style>
</head>
<body>  

<p>New record created successfully</p><br/><br/>
<p>Thank you , <?= $_SESSION['firstName'] ?> !</p><br/><br/>

<?php
    if($_SESSION['type']===0){
        echo '<p>Go to <a href="/assignment/public/locationDashboard">Admin dashboard</a> page</p> ';
    }else{
        echo '<p>Go to <a href="/assignment/public/bookingDashboard">booking dashboard</a> page</p>';
    }
?>

</body>
</html>
