<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Records</title>
<style>
    body { font-family: Arial; background: #f5f5f5; padding: 30px; }
    table { width: 90%; margin: auto; border-collapse: collapse; background: white; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    th { background: #007bff; color: white; }
    a { color: #007bff; text-decoration: none; }
</style>
</head>
<body>
<h2 align="center">Student List</h2>
<table>
<tr>
    <th>ID</th>
    <th>Student No</th>
    <th>Full Name</th>
    <th>Branch</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Date Added</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['student_no']}</td>
        <td>{$row['fullname']}</td>
        <td>{$row['branch']}</td>
        <td>{$row['email']}</td>
        <td>{$row['contact']}</td>
        <td>{$row['date_added']}</td>
        <td>
            <a href='update.php?id={$row['id']}'>Edit</a> | 
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>
<p align="center"><a href="index.php">Back to Home</a></p>
</body>
</html>
