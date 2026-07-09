<?php
include("testlog.php");
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>employee login</title>
    <link rel="stylesheet" href="emplog.css">
</head>
<body>
    <div class="login">
        <form action ="emplog.php" method="POST">
            <h2>Login</h2>
            <label>Email</label>
            <input type="text" id="Email" name="Email">
            <label>password</label>
            <input type="password" id="password" name="password">
            <input type="submit" value="login" name = "btn-emp-submit">
            <p class="employee">Don't have an account: <a href="employee.php">signup here</a></p>


        </form>


    </div>
    
</body>
</html>