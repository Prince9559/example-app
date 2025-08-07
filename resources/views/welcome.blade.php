<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "basic";

// Create connection
$conn = new mysqli($hostname, $username, $password, $database);

// Check connection
if ($conn->connect_error) 
{
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";

if (isset($_POST['name']) && isset($_POST['subject']) && isset($_POST['price'])) 

   {

   $name = $_POST["name"];
   $subject = $_POST["subject"];
   $price = $_POST["price"];

   $stmt = $conn->prepare("INSERT INTO book(name, subject, price) VALUES (?, ?, ?)");
   $stmt->bind_param("sss", $name, $subject, $price);

   $stmt->execute();

   echo "<br>Data inserted successfully!";

   }

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Book Form</title>
</head>
<body>

   <h1>Books Details</h1>

   <form method="POST" action="/">

    <!-- @csrf -->

    <label>Name:
    <input type="text" name="name" required>
    </label><br><br>

    <label>Subject:
    <input type="text" name="subject" required>
    </label><br><br>

    <label>Price:
    <input type="number" name="price" required>
    </label><br><br>

    <input type="submit" value="Submit">
 
   </form>


</body>
</html>
