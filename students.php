<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $year = $_POST['year'];
    $sql = "INSERT INTO students (name, age, sex, year) VALUES ('$name', '$age', '$sex', '$year')";
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } 
else 
{
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<title>Students</title> 
</head> 
<body> 
<fieldset bgcolor="aqua"><legend>Student Registration1/ተማሪ መመዝገብያ ቅፅ</legend> 
<form method="POST"> 
<label for="name">Name:</label>
<input type="text" id="name" name="name" required><br>
<label for="age">Age:</label>
<input type="number" id="age" name="age" required><br>
<label for="sex">Sex:</label>
<select id="sex" name="sex">
<option value="Male">Male</option>
<option value="Female">Female</option>
</select><br><br>
<label for="year">Year:</label>
<input type="text" id="year" name="year" required><br><br>
<button type="submit">Submit</button>
</form>
<h2>Registered Students</h2>
<ul>
<?php
        $result = $conn->query("SELECT * FROM students");
        while ($row = $result->fetch_assoc()) {
            echo "<li>" . $row['name'] . " - " . $row['age'] . " years old - " . $row['sex'] . " - Year: " . $row['year'] . "</li>";
        }
        ?>
</ul></fieldset>
</body>
</html> 