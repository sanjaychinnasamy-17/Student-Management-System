<?php

include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students(name,email,course)
VALUES('$name','$email','$course')";

if(mysqli_query($conn,$sql))
{
echo "Student Added Successfully <br>";
echo "<a href='index.html'>Go Back</a>";
}
else
{
echo "Error";
}

?>