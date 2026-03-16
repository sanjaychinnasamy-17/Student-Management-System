<?php
include "db.php";

$sql = "SELECT * FROM students";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>View Students</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<h2 style="text-align:center">Student List</h2>

<table border="1" align="center" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>

<td>
<a href="delete_student.php?id=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php
}
?>

</table>

<br>
<center>
<a href="index.html">Add New Student</a>
</center>

</body>
</html>