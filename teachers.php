<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $name = $_POST['name']; 
    $subject = $_POST['subject']; 
 
    $sql = "INSERT INTO teachers (name, subject) VALUES ('$name', '$subject')"; 
 
    if ($conn->query($sql) === TRUE) { 
        echo "New record created successfully"; 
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
<title>Teachers</title> 
</head>
<body>
<h1>Teacher Registration</h1>
<form method="POST">
<label for="name">Name:</label>
<input type="text" id="name" name="name" required><br><br>
<label for="subject">Subject:</label>
<input type="text" id="subject" name="subject" required><br><br>
<button type="submit">Submit</button>
</form>
<h2>Registered Teachers</h2> 
<ul> 
<?php 
        $result = $conn->query("SELECT * FROM teachers"); 
        while ($row = $result->fetch_assoc()) { 
            echo "<li>" . $row['name'] . " - Subject: " . $row['subject'] . "</li>"; 
        } 
        ?>
</ul>
</body>
</html> 