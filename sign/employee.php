<?php
include('check.php');
?>

<!DOCTYPE html>
<head>
    <title> student cafeteria managment sysytem</title>
    <link rel="stylesheet" href="empsign.css">
    
</head>
<body>
    
<div class="register">
   

    <h2> employee registration</h2>
    <form  action="employee.php" method="POST">
    <label>Employee Id</label>
    <input type="text" id="emp_id" name="emp_id">
    <label>Firstname</label>
    <input type="text" id="emp_firstname" name="emp_firstname">
    <label>Secondname:</label>
    <input type="text" id="emp_secondname" name="emp_secondname">
    <label>Lastname</label>
    <input type="text" id="emp_lastname" name="emp_lastname">
    <label>Email:</label>
    <input type="text" id="Email" name="Email" >
    <label>phonenumber</label>
    <input type="text" id="phone_number" name="phone_number">
    <label>password</label>
    <input type="password" id="password" name="password">
    <label>confirmpassword:</label>
    <input type="password" id="password" name="confirmpassword">
    <label>Gender</label>
    <select id="Gender" name="Gender">
        <option value="" selected disabled>Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>
    <label>Role</label>
    <select id="role" name="role">
        <option value="" selected disabled>Select Role</option>
        <option>waiter</option>
        <option>cheff</option>
        <option>cleaner</option>
        <option>cashier</option>
        
    </select>
    <input type="submit" value="register" name="btn-emp-submit">
    <p>Already have an account? <a href="empLog.php">login here</a></p>




    </form>



</div>

</body>
</html>