<?php
include('crud.php');

$sql = "SELECT * FROM student";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
</head>
<body>
    <h2>Students List</h2>
    <a href="create_student.php">Add New Student</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>First Name</th>
            <th>Second Name</th>
            <th>Last Name</th>
            <th>Phone Number</th>
            <th>Payment Method</th>
            <th>Department</th>
            <th>Academic Year</th>
            <th>Gender</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Id']; ?></td>
            <td><?= $row['stud_id']; ?></td>
            <td><?= htmlspecialchars($row['stud_firstname']); ?></td>
            <td><?= htmlspecialchars($row['stud_secondname']); ?></td>
            <td><?= htmlspecialchars($row['stud_lastname']); ?></td>
            <td><?= htmlspecialchars($row['stud_phonenum']); ?></td>
            <td><?= htmlspecialchars($row['payment_method']); ?></td>
            <td><?= htmlspecialchars($row['stud_department']); ?></td>
            <td><?= $row['Acadamic_year']; ?></td>
            <td><?= htmlspecialchars($row['gender']); ?></td>
            <td>
                <a href="update_student.php?id=<?= $row['Id']; ?>">Edit</a>
                <a href="delete_student.php?id=<?= $row['Id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>