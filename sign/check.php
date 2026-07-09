
    <?php
    session_start();
    
    $conn=mysqli_connect('localhost','root','','cafe','3307');
    
    if(!$conn){
    die("connection failed:" .mysqli_connect_error());
   
   
    }
   
    $errors= array();          
          //student  
        if(isset($_POST['btn-stud-submit'])){
            $stud_id=$_POST['stud_id'];   
            $stud_firstname = $_POST['stud_firstname'];
            $stud_secondname= $_POST['stud_secondname'];
            $stud_lastname=$_POST['stud_lastname'];
            $Email=$_POST['Email'];
            $phone_number=$_POST['phone_number'];
            $password=$_POST['password'];
            $confirmpassword=$_POST['confirmpassword'];
            $Gender=$_POST['Gender'];
            $Department=$_POST['Department'];
            $Acadamic_year=$_POST['Acadamic_year'];
            $payment_method=$_POST['payment_method'];
            
        if( empty($stud_id ) OR empty( $stud_firstname) OR empty($stud_secondname) OR empty($stud_lastname) OR empty($Email)OR empty($phone_number) OR empty($password) OR empty($confirmpassword)  OR empty($Gender) OR empty($Department)OR empty($Acadamic_year) OR empty($payment_method)){
            array_push($errors, "All fields are requiered");
             
        }
        if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
            array_push($errors,"Email is not valid");
}
        if(strlen($password)<8){
            array_push($errors,"Enter atleast 8 charachter long");

        }
        if($password!==$confirmpassword){
            array_push($errors,"password doesn't match");
        }
        if(count($errors)>0){
            foreach($errors as $error){
                echo "<div class='alert alert-danger>$error</div>";
            }
            
            
    } else {
        $in = "INSERT INTO student (stud_id ,stud_firstname,stud_secondname,stud_lastname,Email,phone_number,password,confirmpassword,Gender,Department,Acadamic_year,payment_method) VALUES ('$stud_id','$stud_firstname', '$stud_secondname', '$stud_lastname', '$Email','$phone_number','$password','$confirmpassword','$Gender','$Department', '$Acadamic_year', '$payment_method')";

        if(mysqli_query($conn, $in)){
            
                header("location: menu.php");
                exit(); 
            } else {
                echo "<div class='alert alert-danger'>Registration failed: " . mysqli_error($conn) . "</div>";
            }
        }
    }   
           


         
        
        
        
        //employee
    if(isset($_POST['btn-emp-submit'])){
        $emp_id=$_POST['emp_id'];
        $emp_firstname=$_POST['emp_firstname'];
        $emp_secondname=$_POST['emp_secondname'];
        $emp_lastname=$_POST['emp_lastname'];
        $Email=$_POST['Email'];
        $phone_number=$_POST['phone_number'];
        $password=$_POST['password'];
        $confirmpassword=$_POST['confirmpassword'];
        $Gender=$_POST['Gender'];
        $role=$_POST['role'];


        if(empty($emp_id) OR empty($emp_firstname ) OR empty($emp_secondname) OR empty($emp_lastname) OR empty($Email)OR empty($phone_number) OR empty($password) OR empty($confirmpassword) OR empty( $Gender ) OR empty($role)){
            array_push($errors, "All fields are requiered");
             
        }
        
        
        if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
            array_push($errors,"Email is not valid");
}
        if(strlen($password)<8){
            array_push($errors,"Enter atleast 8 charachter long");

        }
        if($password!==$confirmpassword){
            array_push($errors,"password doesn't match");
        }
        if(count($errors)>0){
            foreach($errors as $error){
                echo "<div class='alert alert-danger>$error</div>";
            }
            
                
            } else {
                $in = "INSERT INTO employee(emp_id,emp_firstname,emp_secondname,emp_lastname,Email,phone_number,password,confirmpassword,Gender,role) VALUES('$emp_id','$emp_firstname','$emp_secondname', '$emp_lastname','$Email','$phone_number','$password','$confirmpassword','$Gender','$role')";

                
        if(mysqli_query($conn, $in)){
            
                header("location: empdashboard.php");
                exit(); 
            } else {
                echo "<div class='alert alert-danger'>Registration failed: " . mysqli_error($conn) . "</div>";
            }
                
               

            }
            
        }

             
     
    // major_cat
    if(isset($_POST['btn-maj-submit'])){
        $itemmaj_id=$_POST['itemmaj_id'];
        $itemmaj_name=$_POST['itemmaj_name'];
        $description=$_POST['description'];

        $in ="INSERT INTO itemmaj_cat(itemmaj_id,itemmaj_name,description) values( '$itemmaj_id','$itemmaj_name', '$description')";
        mysqli($conn,$in);
    }

//admin
    if(isset($_POST['btn-admin-submit'])){
        $admin_firstname=$_POST['admin_firstname'];
        $admin_secondname=$_POST['admin_secondname'];
        $admin_lastname=$_POST['admin_lastname'];
        $Email=$_POST['Email'];
        $phone_number=$_POST['phone_number'];
        $password=$_POST['password'];
        $confirmpassword=$_POST['confirmpassword'];
        $role=$_POST['role'];

        $errors=array();


        if(empty($admin_firstname) OR empty($admin_secondname) OR empty($admin_lastname) OR empty($Email) OR empty($phone_number)OR empty($password) OR empty($confirmpassword ) OR empty($role)){
           array_push($errors, "All fields are requiered");
             
       }
        
        
       if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
            array_push($errors,"Email is not valid");
}
        if(strlen($password)<8){
            array_push($errors,"Enter atleast 8 charachter long");

       }
        if($password!==$confirmpassword){
           array_push($errors,"password doesn't match");
        }
    if(count($errors)>0){
    foreach($errors as $error){
                echo "<div class='alert alert-danger>$error</div>";
            }
            
}else{ 
    $in = "INSERT INTO Admin (admin_firstname,admin_secondname,admin_lastname,Email,phone_number,password,confirmpassword,role) VALUES ('$admin_firstname', '$admin_secondname', '$admin_lastname', '$Email','$phone_number','$password','$confirmpassword','$role')";
    if(mysqli_query($conn, $in)){
            
                header("location:Admindashboard.php");
                exit(); 
            } else {
                echo "<div class='alert alert-danger'>Registration failed: " . mysqli_error($conn) . "</div>";
            }


}

    }
        
        ?>
           


        
        


