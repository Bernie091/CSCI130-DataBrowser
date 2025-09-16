<?php
$servername = "localhost";
$username = "Bernardo";
$password = "password6";
$dbname = "pokemonDB";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

insertPokemon();

$conn->close();

function insertPokemon() {
    global $conn;

    // Read the JSON file
    $jsonFile = file_get_contents('php://input');

    // Decode the JSON data
    $pokemonData = json_decode($jsonFile, true);
    // Insert Pokemon data into the table
    $existsQuery = $conn->prepare("SELECT * FROM Pokemon WHERE pokedex_Number = ?");
    $existsQuery1 = $conn->prepare("SELECT * FROM Pokemon WHERE Evolution = ?");
    $existsQuery2 = $conn->prepare("SELECT * FROM Pokemon WHERE Element = ?");
    $existsQuery3 = $conn->prepare("SELECT * FROM Pokemon WHERE Pokemon_name = ?");
    $existsQuery4 = $conn->prepare("SELECT * FROM Pokemon WHERE Legendary = ?");
    $existsQuery->bind_param("i", $pokedex_Number);
    $existsQuery1->bind_param("s", $evolution);
    $existsQuery2->bind_param("s", $element);
    $existsQuery3->bind_param("s", $name);
    $existsQuery4->bind_param("s", $legendary);

    $insertQuery = $conn->prepare("INSERT INTO Pokemon (pokedex_Number, Evolution, Element, Pokemon_name, Legendary) VALUES (?, ?, ?, ?, ?)");
    $insertQuery->bind_param("issss", $pokedex_Number, $evolution, $element, $name, $legendary);

    $conn->begin_transaction();

    foreach ($pokemonData as $pokemon) {
        $pokedex_Number = $pokemon['Pokedex_Number'];
        $evolution = $pokemon['evolution'];
        $element = $pokemon['element'];
        $name = $pokemon['name'];
        $legendary = $pokemon['legendary'];

        $existsQuery->execute();
        $result = $existsQuery->get_result();

        if ($result->num_rows == 0) {
            $insertQuery->execute();

            if ($insertQuery->affected_rows > 0) {
                echo "Record inserted successfully for $name<br>";
            } else {
                echo "Error inserting record for $name: " . $insertQuery->error . "<br>";
                $conn->rollback();
            }
        } else {
            echo "Record for $name already exists<br>";
        }
    }

    $conn->commit();

    $existsQuery->close();
    $insertQuery->close();
}

?>
