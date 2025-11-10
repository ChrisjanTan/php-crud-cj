<?php include('config/db.php');

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Student</title>
<style>
body { font-family: Arial; background: #f5f5f5; padding: 30px; }
form { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; }
input, select { width: 100%; padding: 8px; margin: 5px 0; }
button { padding: 8px 15px; background: #ffc107; border: none; cursor: pointer; }
</style>
</head>
<body>
<h2 align="center">Update Student</h2>
<form method="POST">
    <input type="text" name="student_no" value="<?= $row['student_no']; ?>" required>
    <input type="text" name="fullname" value="<?= $row['fullname']; ?>" required>
    <select name="branch" required>
        <option value="Science" <?= $row['branch']=="Science"?"selected":"" ?>>Science</option>
        <option value="Engineering" <?= $row['branch']=="Engineering"?"selected":"" ?>>Engineering</option>
        <option value="Business" <?= $row['branch']=="Business"?"selected":"" ?>>Business</option>
    </select>
    <input type="email" name="email" value="<?= $row['email']; ?>" required>
    <input type="text" name="contact" value="<?= $row['contact']; ?>">
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $student_no = $_POST['student_no'];
    $fullname = $_POST['fullname'];
    $branch = $_POST['branch'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $sql = "UPDATE students SET student_no='$student_no', fullname='$fullname', branch='$branch', 
            email='$email', contact='$contact' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='text-align:center;color:green;'>Record updated successfully!</p>";
    } else {
        echo "<p style='text-align:center;color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
<p align="center"><a href="read.php">Back to List</a></p>
</body>
</html>
