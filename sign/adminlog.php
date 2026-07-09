<?php
include('checkadmin.php');
?>

<!DOCTYPE html>
<head>
    <title> student cafeteria managment sysytem</title>
    <link rel="stylesheet" href="adminlog.css">
</head>
<body>
    <div class="Adminlog-box">
        <h2>Login</h2>
        <form action="adminlog.php" method="POST">
            
            <label>Email</label>
            <input type="text" id="Email" name="Email">
            <label>password</label>
            <input type="password" id="password" name="password">
            <input type="submit"  value="login" name="btn-admin-submit">
            <p> Don't have an account? <a href="adminsignup.php">signup here</a></p>
    
    
    
    
        </form>
    
    
    
    </div>
    
    
    </body>
    </html>
    