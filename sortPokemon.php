<?php
$servername = "localhost";
$username = "Bernardo";
$password = "password6";
$dbname = "pokemonDB";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$table = 'pokemon';
$column = 'name';

// SQL query to select and sort data from the table
$sql = "SELECT * FROM $table ORDER BY $column";
$result = $conn->query($sql);

if ($result === FALSE) {
    echo "Error selecting and sorting data: " . $conn->error;
} else {
    // Store the sorted data in an array
    $sortedData = array();

    while ($row = $result->fetch_assoc()) {
        $sortedData[] = $row;
    }

    // Echo the sorted data in JSON format
    echo json_encode($sortedData);

}

// Close connection
$conn->close();
?>
