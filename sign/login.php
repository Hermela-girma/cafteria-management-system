<?php
include('testlog.php');
?>

<!DOCTYPE html>
<head>
    <title> student cafeteria managment sysytem</title>
    <link rel="stylesheet" href="log.css">
</head>
<body>
    
    
    <div class="login-box">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            
            <label>Email</label>
            <input type="text" id="Email" name="Email">
            <label>password</label>
            <input type="password" id="password" name="password">
            <input type="submit"  value="login" name="btn-stud-submit">
            <p> Don't have an account? <a href="register.php">signup here</a></p>
    
    
    
    
        </form>
    
    
    
    </div>


    
    </body>
    </html>
    