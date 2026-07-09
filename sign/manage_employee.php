<?php
$conn = mysqli_connect('localhost', 'root', '', 'cafe', '3307');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Create, Update, and Delete operations for employees
if (isset($_POST['create'])) {
    // Collect data
    $emp_id = $_POST['emp_id'];
    $emp_firstname = $_POST['emp_firstname'];
    $emp_secondname= $_POST['emp_secondname'];
    $emp_lastname = $_POST['emp_lastname'];
    $Email = $_POST['Email'];
    $phone_number = $_POST['phone_number'];
    $password= $_POST['password'];
    $confirmpassword= $_POST['confirmpassword'];
    $Gender = $_POST['Gender'];
    $role= $_POST['role'];
    

    $query = "INSERT INTO employee (emp_id, emp_firstname, emp_secondname,emp_lastname, Email, phone_number, password,confirmpassword,Gender, role) 
    VALUES ('$emp_id', '$emp_firstname','$emp_secondname', '$emp_lastname', '$Email', '$phone_number', '$password','$confirmpassword', '$Gender','$role')";
    mysqli_query($conn, $query);

} elseif (isset($_POST['update'])) {
    $emp_id = $_POST['emp_id'];
    $emp_firstname = $_POST['emp_firstname'];
    $emp_secondname= $_POST['emp_secondname'];
    $emp_lastname = $_POST['emp_lastname'];
    $Email = $_POST['Email'];
    $phone_number = $_POST['phone_number'];
    $password= $_POST['password'];
    $confirmpassword= $_POST['confirmpassword'];
    $Gender = $_POST['Gender'];
    $role= $_POST['role'];

    // Update query
    $query = "UPDATE employee SET emp_id='$emp_id',emp_firstname='$emp_firstname', emp_secondname='$emp_secondname', emp_lastname='$emp_lastname', Email='$Email', phone_number='$phone_number', password='$password',confirmpassword='$confirmpassword', Gender='$Gender', role='$role' WHERE emp_id='$emp_id'";
    mysqli_query($conn, $query);

} elseif (isset($_POST['delete'])) {
    // Delete operation
    $emp_id = $_POST['emp_id'];
    $query = "DELETE FROM employee WHERE emp_id='$emp_id'";
    mysqli_query($conn, $query);
}

// Fetch employee records
$result = mysqli_query($conn, "SELECT * FROM employee");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Employees</title>
    <link rel="stylesheet" href="manageemp.css">
</head>
<body>
    
    <h1>Manage Employees</h1>

    <!-- Form to add/update employee -->
    <h2>Add/Update Employee</h2>
    <div class="emp1">
        <form method="POST" action="manage_employee.php">
            <input type="text" name="emp_id" id="emp_id" placeholder="Employee ID" required>
            <input type="text" name="emp_firstname" id="emp_firstname" placeholder="First Name" required>
            <input type="text" name="emp_secondname" id="emp_secondname" placeholder="second Name" required>
            <input type="text" name="emp_lastname" id="emp_lastname" placeholder="last name" required>
            <input type="text" name="Email" id="Email" placeholder="Email" required>
            <input type="text" name="phone_number" id="phone_number" placeholder="Phone Number" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="password" name="confirmpassword" id="confirmpassword" placeholder="confirmPassword" required>
            <input type="text" name="Gender" id="Gender" placeholder="Gender" required>
            <input type="text" name="role" id="role" placeholder="role" required>
            
            <button type="submit" name="create">Add Employee</button>
            <button type="submit" name="update">Update Employee</button>
        </form>
    </div>

    <h2>Employee Info</h2>
    <table border='1'>
        <tr>
            <th>Employee ID</th>
            <th>First Name</th>
            <th>second Name</th>
            <th>last Name</th>
            <th>Email</th>
            <th>phone_number</th>
            <th>Password</th>
            <th>confirmpassword</th>
            <th>Gender</th>
            <th>role</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['emp_id']; ?></td>
            <td><?php echo $row['emp_firstname']; ?></td>
            <td><?php echo $row['emp_secondname']; ?></td>
            <td><?php echo $row['emp_lastname']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><?php echo $row['phone_number']; ?></td>
            <td><?php echo $row['password']; ?></td>
            <td><?php echo $row['confirmpassword']; ?></td>
            <td><?php echo $row['Gender']; ?></td>
            <td><?php echo $row['role']; ?></td>
            <td>
                <button onclick="edit('<?php echo $row['emp_id']; ?>', '<?php echo htmlspecialchars($row['emp_firstname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['emp_secondname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['emp_lastname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['Email'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['phone_number'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['password'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($row['confirmpassword'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($row['Gender'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($row['role'], ENT_QUOTES); ?>')">Edit</button>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="emp_id" value="<?php echo $row['emp_id']; ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <script>
        function edit(emp_id, emp_firstname, emp_secondname,  emp_lastname,Email, phone_number,password,confirmpassword, Gender, role) {
            document.getElementById('emp_id').value = emp_id;
            document.getElementById('emp_firstname').value = emp_firstname;
            document.getElementById('emp_secondname').value = emp_secondname;
            document.getElementById('emp_lastname').value =emp_lastname;
            document.getElementById('Email').value = Email;
            document.getElementById('phone_number').value =phhone_number;
            document.getElementById('password').value = password;
            document.getElementById('confirmpassword').value = confirmpassword;
            document.getElementById('Gender').value = Gender;
            document.getElementById('role').value = role;
        }
    </script>
</body>
</html>