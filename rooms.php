Roooms.php
<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_number = $_POST['room_number'];
    $capacity = $_POST['capacity'];
	$location = $_POST['location'];
    $sql = "INSERT INTO rooms (room_number,capacity,location) VALUES ('$room_number', '$capacity','$location')"; 
 
    if ($conn->query($sql) === TRUE) { 
        echo "New Rooms recorded successfully"; 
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
<title>Rooms</title> 
</head> 
<body> 
<fieldset><legend>Rooms Registration</legend> 
<form method="POST"> 
<label for="room_number">Room Number:</label> 
<input type="text" id="room_number" name="room_number" required><br><br> 
 
<label for="capacity">Capacity:</label> 
<input type="text" id="capacity" name="capacity" required><br><br> 
		 
		<label for="location">Location:</label> 
<input type="text" id="location" name="location" required><br><br> 
		 
<button type="submit">Submit</button> 
</form>
<h2>Registered Rooms</h2>
<ul>
<?php
        $result = $conn->query("SELECT * FROM rooms");
        while ($row = $result->fetch_assoc()) {
            echo "<li>" . $row['room_number'] . " - " . $row['capacity'] . " Capacity - " . $row['location'] . " - Locations " . "</li>";
        }
        ?>
</ul>
</body></fieldset>
</html> 