<!DOCTYPE html>
<html>
  <head>
    <style>
      #jsonInfo {
        display: flex;
        justify-content: center;
        align-items: center;
        
      }
      .buttons
      {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 300px; /* Optional: Set a fixed height or adjust as needed */
      }
       
    </style>
  </head>
<body>
 <!--<img src="PokemonBG.jpeg"> --> 




<div id="jsonInfo"></div>
<!-- Add input fields for Pokemon properties -->
<label for="PokemonNum">Pokedex#</label>
<input type="text" id="PokemonNum" readonly>
<br>

<label for="Names">Name</label>
<input type="text" id="Names" readonly>
<br>


<label  for="Element">Element Type</label>
<input type="text" id="Element" readonly>
<br>

<label for="Evolution">Evolution</label>
<input type="text" id="Evolution" readonly>
<br>



<label for="Legendary">Legendary</label>
<input type="text" id="Legendary" readonly>
<br>


<table>




<tr>
<td><div class="buttons" id="firstpokemonbuttonContainer"></div></td>
<td><div class="buttons" id="lastpokemonbuttonContainer"></div></td>
<td><div class="buttons" id="prevbuttonContainer"></div></td>
<td ><div class="buttons" id="nextbuttonContainer"></div></td>
<td ><div class="buttons" id="editbuttonContainer"></div></td>
<td ><div class="buttons" id="savebuttonContainer"></div></td>
<td ><div class="buttons" id="saveallbuttonContainer"></div></td>
<td ><div class="buttons" id="deletebuttonContainer"></div></td>
<td ><div class="buttons" id="insertbuttonContainer"></div></td>
<td ><div class="buttons" id="sortButtonContainer"></div></td>
<td ><div class="buttons" id="sortpokedexButtonContainer"></div></td>


<div id="indexInfo"></div>
<div id="sizeofCollection"></div>

<form action="uploadfile.php" method="post" enctype="multipart/form-data">
<td><input type="file" name="fileup" id="fileup"> <input type="submit" value="Upload Image" name="submit"></td>
</form>
</tr>
</table>
<?php

session_start();

// Check if a session variable exists; if not, create one
if (!isset($_SESSION['user'])) {
  $_SESSION['user'] = 'some_unique_identifier';
}


?>


</body>
<script src="JS1 file.js"></script>


</html>