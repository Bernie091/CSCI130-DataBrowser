<?php
$servername = "localhost"; // default server name
$username = "Bernardo"; // user name that you created
$password = "password6"; // password that you created
$dbname = "pokemonDB";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) 
    echo "could not connect";
else
{
    echo "Connected";
    DeletePokemon();
    
}

$data = json_decode(file_get_contents('php://input'), true);

if($data!=null)
{
    DeletePokemon();
    insertnewPokemon();

}
$conn->close();




function DeletePokemon()
{
    global $conn, $servername, $username, $password, $dbname;

$conn = new mysqli($servername, $username, $password, $dbname);
$sql="DELETE FROM Pokemon";
$conn->query($sql);
//$conn->close();
}

function insertnewPokemon()
{
    global $conn, $servername, $username, $password, $dbname,$data;
    
    $pokemonData=$data;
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