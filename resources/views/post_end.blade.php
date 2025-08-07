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

/********************************************* Insert Query *******************************************/

// if (isset($_POST['name']) && isset($_POST['subject']) && isset($_POST['price'])) 
//    {
//    $name = $_POST["name"];
//    $subject = $_POST["subject"];
//    $price = $_POST["price"];

//    $stmt = $conn->prepare("INSERT INTO book(name, subject, price) VALUES (?, ?, ?)");
//    $stmt->bind_param("sss", $name, $subject, $price);
   
//    $stmt->execute();
//    echo "<br>Data inserted successfully!";
//    }


/************************************** Delete Query ****************************************************/

// $stmt = $conn->prepare("DELETE FROM book WHERE id = '59'");

// $stmt->execute();

// echo "<br>Data Delete successfully!";

/************************************************* Update Query ****************************************/

$stmt = $conn->prepare("UPDATE book SET name = 'Rajan' WHERE name = 'Prince Kumar'");

$stmt->execute();

echo "<br>Data Update successfully!";


?>

