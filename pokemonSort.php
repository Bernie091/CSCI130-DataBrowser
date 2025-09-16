<?php
$servername = "localhost"; // default server name
$username = "Bernardo"; // user name that you created
$password = "password6"; // password that you created
$dbname = "pokemonDB";
//$c="Pokemon";
if(isset($_POST["PokemonInfo"]))
{
    $PokemonSorted=$_POST["PokemonInfo"];
    
} 

echo 'working';

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

foreach($PokemonSorted as $index => $value) 
{
    $sql= "UPDATE pokemon SET
           Pokemon_name= $PokemonSorted[$index],
           Element=$PokemonSorted[$index],
           Evolution=$PokemonSorted[$index],
           pokedex_Number=$PokemonSorted[$index],
           Legendary=$PokemonSorted[$index]";
    $conn->query($sql);
}


$conn->close();

?>