<?php
include('check.php');
?>

<!DOCTYPE html>
<head>
    <title> student cafeteria managment sysytem</title>
    <link rel="stylesheet" href="register.css">
    
</head>
<body>
    
<div class="signup">
   

    <h2> student registration</h2>
    <form  action="register.php" method="POST">
        <label>student ID</label>
        <input type="text" id="stud_id" name="stud_id">
        <label>Firstname</label>
        <input type="text" id="stud_firstname" name="stud_firstname">
        <label>Secondname </label>
        <input type="text" id="stud_secondname" name="stud_secondname">
        <label>Lastname</label>
        <input type="text" id="stud_lastname" name="stud_lastname">
        <label>Email</label>
        <input type="text" id="Email" name="Email" >
        <label>phonenumber</label>
        <input type="text" id="phone_number" name="phone_number">
        <label>password</label>
        <input type="password" id="password" name="password">
        <label>confirmpassword </label>
        <input type="password" id="confirmpassword" name="confirmpassword">
        <label>Gender</label>
        <select id="Gender" name="Gender">
             <option value="" selected disabled>Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>
        <label>Acadamic year</label>
        <input type="text" id="Acadamic_year" name="Acadamic_year">
        <label>Department</label>
        <input type="text" id="Department" name="Department">
        <label> payment_method</label>
        <select id="payment_method" name="payment_method">
             <option value="" selected disabled>Select payment method</option>
                <option>card</option>
                <option>cash</option>
        </select>
            
            
        <input type="submit" value="register"   name="btn-stud-submit">
        <p>Already have an account? <a href="Login.php">login here</a></p>




    </form>



</div>

</body>
</html>