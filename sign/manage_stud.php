<?php
$conn = mysqli_connect('localhost', 'root', '', 'cafe', '3307');


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (isset($_POST['create'])) {
    // Collect data
    $stud_id = $_POST['stud_id'];
    $stud_firstname = $_POST['stud_firstname'];
    $stud_secondname = $_POST['stud_secondname'];
    $stud_lastname = $_POST['stud_lastname'];
    $Email = $_POST['Email'];
    $phone_number = $_POST['phone_number'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $Gender = $_POST['Gender'];
    $Department = $_POST['Department'];
    $Acadamic_year = $_POST['Acadamic_year'];
    $payment_method = $_POST['payment_method'];

    
    $query = "INSERT INTO student (stud_id, stud_firstname, stud_secondname, stud_lastname, Email, phone_number, password, confirmpassword, Gender, Department, Acadamic_year, payment_method) 
              VALUES ('$stud_id', '$stud_firstname', '$stud_secondname', '$stud_lastname', '$Email', '$phone_number', '$password', '$confirmpassword', '$Gender', '$Department', '$Acadamic_year', '$payment_method')";
    mysqli_query($conn, $query);

} elseif (isset($_POST['update'])) {
    
    $stud_id = $_POST['stud_id'];
    $stud_firstname = $_POST['stud_firstname'];
    $stud_secondname = $_POST['stud_secondname'];
    $stud_lastname = $_POST['stud_lastname'];
    $Email = $_POST['Email'];
    $phone_number = $_POST['phone_number'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $Gender = $_POST['Gender'];
    $Department = $_POST['Department'];
    $Acadamic_year = $_POST['Acadamic_year'];
    $payment_method = $_POST['payment_method'];

    // Update query
    $query = "UPDATE student SET stud_firstname='$stud_firstname', stud_secondname='$stud_secondname', stud_lastname='$stud_lastname', Email='$Email', phone_number='$phone_number', password='$password', confirmpassword='$confirmpassword', Gender='$Gender', Department='$Department', Acadamic_year='$Acadamic_year', payment_method='$payment_method' WHERE stud_id='$stud_id'";
    mysqli_query($conn, $query);
} elseif (isset($_POST['delete'])) {
    // Delete operation
    $stud_id = $_POST['stud_id'];
    $query = "DELETE FROM student WHERE stud_id='$stud_id'";
    mysqli_query($conn, $query);
}

// Fetch student records
$result = mysqli_query($conn, "SELECT * FROM student");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="managestud.css">
</head>
<body>
    
    <h1>Manage Students</h1>

    <!-- Form to add/update student -->
    <h2>Add/Update Student</h2>
    <div class="stud1">
        <form method="POST" action="manage_stud.php">
            <input type="text" name="stud_id" id="stud_id" placeholder="id" required>
            <input type="text" name="stud_firstname" id="stud_firstname" placeholder="First Name" required>
            <input type="text" name="stud_secondname" id="stud_secondname" placeholder="Second Name" required>
            <input type="text" name="stud_lastname" id="stud_lastname" placeholder="Last Name" required>
            <input type="email" name="Email" id="Email" placeholder="Email" required>
            <input type="text" name="phone_number" id="phone_number" placeholder="Phone Number" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" required>
            <input type="text" name="Gender" id="Gender" placeholder="Gender" required>
            <input type="text" name="Department" id="Department" placeholder="Department" required>
            <input type="text" name="Acadamic_year" id="Acadamic_year" placeholder="Academic Year" required>
            <input type="text" name="payment_method" id="payment_method" placeholder="Payment Method" required>
            
            <button type="submit" name="create">Add Student</button>
            <button type="submit" name="update">Update Student</button>
        </form>
    </div>

    <h2>Student Info</h2>
    <table border='1'>
        <tr>
            <th>Student ID</th>
            <th>First Name</th>
            <th>Second Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Password</th>
            <th>Confirm Password</th>
            <th>Gender</th>
            <th>Department</th>
            <th>Academic Year</th>
            <th>Payment Method</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['stud_id']; ?></td>
            <td><?php echo $row['stud_firstname']; ?></td>
            <td><?php echo $row['stud_secondname']; ?></td>
            <td><?php echo $row['stud_lastname']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><?php echo $row['phone_number']; ?></td>
            <td><?php echo $row['password']; ?></td>
            <td><?php echo $row['confirmpassword']; ?></td>
            <td><?php echo $row['Gender']; ?></td>
            <td><?php echo $row['Department']; ?></td>
            <td><?php echo $row['Acadamic_year']; ?></td>
            <td><?php echo $row['payment_method']; ?></td>
            <td>
                <button onclick="edit('<?php echo $row['stud_id']; ?>', '<?php echo htmlspecialchars($row['stud_firstname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['stud_secondname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['stud_lastname'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['Email'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['phone_number'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['password'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['confirmpassword'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['Gender'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['Department'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['Acadamic_year'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['payment_method'], ENT_QUOTES); ?>')">Edit</button>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="stud_id" value="<?php echo $row['stud_id']; ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <script>
        function edit(stud_id, stud_firstname, stud_secondname, stud_lastname, Email, phone_number, password, confirmpassword, Gender, Department, Acadamic_year, payment_method) {
            document.getElementById('stud_id').value = stud_id;
            document.getElementById('stud_firstname').value = stud_firstname;
            document.getElementById('stud_secondname').value = stud_secondname;
            document.getElementById('stud_lastname').value = stud_lastname;
            document.getElementById('Email').value = Email;
            document.getElementById('phone_number').value = phone_number;
            document.getElementById('password').value = password;
            document.getElementById('confirmpassword').value = confirmpassword;
            document.getElementById('Gender').value = Gender;
            document.getElementById('Department').value = Department;
            document.getElementById('Acadamic_year').value = Acadamic_year;
            document.getElementById('payment_method').value = payment_method;
        }
    </script>
</body>
</html>