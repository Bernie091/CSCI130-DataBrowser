<?php
$servername = "localhost";
$username = "Bernardo";
$password = "password6";
$dbname = "pokemonDB";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Receive JSON data
$data = json_decode(file_get_contents("php://input"));

// Extract Pokedex Number
$pokedexNumber = $data->Pokedex_Number;

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM Pokemon WHERE pokedex_Number = ?");
$stmt->bind_param("i", $pokedexNumber);
$stmt->execute();
$stmt->close();

$conn->close();
?>
