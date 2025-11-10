<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 30px; }
        form { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; }
        button { padding: 8px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
        a { display: block; text-align: center; margin-top: 10px; color: #007bff; }
    </style>
</head>
<body>
<h2 align="center">Add New Student</h2>
<form method="POST">
    <input type="text" name="student_no" placeholder="Student Number" required>
    <input type="text" name="fullname" placeholder="Full Name" required>
    <select name="branch" required>
        <option value="">Select Branch</option>
        <option>Science</option>
        <option>Engineering</option>
        <option>Business</option>
    </select>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="contact" placeholder="Contact Number">
    <button type="submit" name="save">Save</button>
</form>
<a href="index.php">Back to Home</a>

<?php
if (isset($_POST['save'])) {
    $student_no = $_POST['student_no'];
    $fullname = $_POST['fullname'];
    $branch = $_POST['branch'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO students (student_no, fullname, branch, email, contact)
            VALUES ('$student_no','$fullname','$branch','$email','$contact')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='text-align:center;color:green;'>Record added successfully!</p>";
    } else {
        echo "<p style='text-align:center;color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
</body>
</html>
