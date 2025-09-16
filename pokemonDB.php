<?php
$servername = "localhost"; // default server name
$username = "Bernardo"; // user name that you created
$password = "password6"; // password that you created
$dbname = "pokemonDB";

//$c="Pokemon";

CreateDB($dbname);

createTable();
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
insertPokemon();


$conn->close();



function CreateDB($dbname) {
    
   
	global $servername, $username, $password;
    
	// Create connection
	$conn = new mysqli($servername, $username, $password);
    echo "heres     ";
	// Check connection
    
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error ."<br>");
	} 
	echo "Connected successfully <br>";
	// Creation of the database
	$sql = "CREATE DATABASE ". $dbname;
    
	    if ($conn->query($sql)) {
	    	echo "Database ". $dbname ." created successfully<br>";
	    } else {
		    echo "Error creating database ". $dbname ." : " . $conn->error ."<br>";
	    }
    
	// close the connection
	$conn->close();
    
}

function createTable()
{
    global $servername, $username, $password, $dbname;
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error . "<br>");
    }
    
    // Check if the table already exists
    $tableExists = $conn->query("SHOW TABLES LIKE 'Pokemon'")->num_rows > 0;
    
    if (!$tableExists) {
        // Table doesn't exist, create it
        $sql = "CREATE TABLE Pokemon (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
            Pokedex_Number INT, 
            evolution VARCHAR(30),
            element VARCHAR(20),
            name VARCHAR(20),
            legendary VARCHAR(20),
            img VARCHAR(255),
            image_filepath VARCHAR(255)
        )";

        
        if ($conn->query($sql)) {
            echo "Table Pokemon created successfully<br>";
        } else {
            echo "Error creating table Pokemon: " . $conn->error . "<br>";
        }
    } else {
        echo "Table Pokemon already exists<br>";
    }

    // Close the connection
    $conn->close();
}

function insertPokemon()
{
    global $conn; // Ensure $conn is declared as global

    // Read the JSON file
    $jsonFile = 'Pokemon_data.json'; // Updated file name
    $jsonData = file_get_contents($jsonFile);

    // Decode the JSON data
    $pokemonData = json_decode($jsonData, true);

    
    // Insert Pokemon data into the table
    foreach ($pokemonData as $pokemon) {
        
        $Pokedex_Number = $pokemon['Pokedex_Number'];
        $evolution = $pokemon['evolution'];
        $element = $pokemon['element'];
        $name = $pokemon['name'];
        $legendary = $pokemon['legendary'];
        $img=$pokemon['img'];

		// Check if the record already exists
        $existsQuery = "SELECT * FROM Pokemon WHERE Pokedex_Number = $Pokedex_Number";
        $result = $conn->query($existsQuery);

		if($result->num_rows == 0) {

        // Insert data into the "Pokemon" table
        $sql = "INSERT INTO Pokemon (Pokedex_Number, evolution, element, name, legendary,img)
        VALUES ($Pokedex_Number, '$evolution', '$element', '$name', '$legendary', '$img')";

		}
        if ($conn->query($sql) === TRUE) {
            echo "Record inserted successfully for $name<br>";
        } else {
            echo "Error inserting record for $name: " . $conn->error . "<br>";
        }
    }
}



?>