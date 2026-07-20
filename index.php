<?php
include 'db.php';

// حفظ البيانات
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "INSERT INTO users (name, age, status)
            VALUES ('$name', '$age', 0)";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Task</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>User Information</h2>

<form method="POST" class="form">
    <input type="text" name="name" placeholder="Enter Name" required>

    <input type="number" name="age" placeholder="Enter Age" required>

    <button type="submit" name="submit">Submit</button>
</form>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php

$result = $conn->query("SELECT * FROM users");

while($row = $result->fetch_assoc()){

?>

<tr id="row<?php echo $row['id']; ?>">

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['age']; ?></td>

<td id="status<?php echo $row['id']; ?>">
    <?php echo $row['status']; ?>
</td>

<td>
<button onclick="toggleStatus(<?php echo $row['id']; ?>)">
Toggle
</button>
</td>

</tr>

<?php
}
?>

</table>

<script src="script.js"></script>

</body>
</html>