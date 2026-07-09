<?php
include('check.php');
?>



<!DOCTYPE html>
<head>
    <title> student cafeteria managment sysytem</title>
    <link rel="stylesheet" href="adminsign.css">
    
</head>
<body>
    
<div class="Admin">
   

    <h2> Admin registration</h2>
    <form  action="adminsignup.php" method="POST">
        
        
        <label>Firstname</label>
        <input type="text" id="admin_firstname" name="admin_firstname">
        <label>Secondname </label>
        <input type="text" id="admin_secondname" name="admin_secondname">
        <label>Lastname</label>
        <input type="text" id="admin_lastname" name="admin_lastname">
        <label>Email</label>
        <input type="text" id="Email" name="Email" >
        <label>phonenumber</label>
        <input type="text" id="phone_number" name="phone_number">
        <label>password</label>
        <input type="password" id="password" name="password">
        <label>confirmpassword </label>
        <input type="password" id="confirmpassword" name="confirmpassword">
        <label>Role</label>
        <select id="role" name="role">
             <option value="" selected disabled>Select Role</option> 
            <option>Admin</option>
            <option>manager</option>
            
        </select>
        
        
            
            
        <input type="submit" value="register"   name="btn-admin-submit">
        <p>Already have an account? <a href="adminLog.php">login here</a></p>




    </form>



</div>

</body>
</html>