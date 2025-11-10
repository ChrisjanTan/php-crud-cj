<?php include('config/db.php');

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Student</title>
<style>
body { font-family: Arial; background: #ffecec; padding: 30px; text-align: center; }
button { padding: 10px 20px; margin: 10px; cursor: pointer; }
.delete { background: #dc3545; color: white; border: none; }
.cancel { background: #6c757d; color: white; border: none; }
</style>
</head>
<body>
<h2>Are you sure you want to delete <span style="color:red"><?= $row['fullname']; ?></span>?</h2>
<form method="POST">
    <button class="delete" name="confirm">Yes, Delete</button>
    <a href="read.php"><button type="button" class="cancel">Cancel</button></a>
</form>

<?php
if (isset($_POST['confirm'])) {
    $sql = "DELETE FROM students WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>Record deleted successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
</body>
</html>
