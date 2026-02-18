Course.php
<?php 
include 'db.php'; 
 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];
    $sql = "INSERT INTO courses (course_name, description) VALUES ('$course_name', '$description')";
    if ($conn->query($sql) === TRUE) {
        echo "New Course recorded successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    } 
} 
?> 
 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<title>Courses</title> 
</head> 
<body> 
<fieldset><legend>Course Registration</legend> 
<form method="POST"> 
<label for="course_name">Course Name:</label> 
<input type="text" id="course_name" name="course_name" required><br><br> 
 
<label for="description">Description:</label> 
<input type="text" id="description" name="description" required><br><br> 
 
<button type="submit">Submit</button> 
</form> 
 
<h2>Registered Courses</h2> 
<ul> 
<?php 
        $result = $conn->query("SELECT * FROM courses"); 
        while ($row = $result->fetch_assoc()) { 
            echo "<li>" . $row['course_name'] . " - Description: " . $row['description'] . "</li>"; 
        } 
        ?> 
</ul> </fieldset>
</body> 
</html> 