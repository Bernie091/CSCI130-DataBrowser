<?php 
$servername = "localhost"; // default server name
$username = "Bernardo"; // user name that you created
$password = "password6"; // password that you created
$dbname = "pokemonDB";
$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "DROP TABLE pokemon";


if ($conn->query($sql) === TRUE) {
    echo "Table pokemon dropped successfully";
} else {
    echo "Error dropping table: " . $conn->error;
}

// Close connection
$conn->close();



?>