var index = 0;
var displayAll = true;
var saveState=false;

class Pokemon 
{
  constructor(Pokedex_Number, evolution, element, name, legendary, img) {
    this.Pokedex_Number = Pokedex_Number;
    this.evolution = evolution;
    this.element = element;//category
    this.name = name;
    this.legendary = legendary;
    this.img = img;
  }
}




let pokemonInfo = [
  new Pokemon(1, 'yes', 'grass', 'Bulbasaur', 'no', 'bulbasaur.png'),
  new Pokemon(2, 'yes', 'grass', 'Ivysaur', 'no', 'ivysaur.png'),
  new Pokemon(3, 'no', 'grass', 'Venasaur', 'no', 'Venasaur.png'),
  new Pokemon(4, 'yes', 'fire', 'Charmander', 'no', 'Charmander.png'),
  new Pokemon(5, 'yes', 'fire', 'Charmeleon', 'no', 'Charmeleon.png')
];



  if (displayAll == true) {
   
 
    const prevbuttonContainer = document.getElementById("prevbuttonContainer");
    const prevbutton = document.createElement('button');
    prevbutton.textContent = 'prev';
    prevbuttonContainer.appendChild(prevbutton);
    prevbutton.addEventListener("click", prevPage);

    const nextbuttonContainer = document.getElementById("nextbuttonContainer");
    const nextbutton = document.createElement("button");
    nextbutton.textContent = "Next";
    nextbuttonContainer.appendChild(nextbutton);
    nextbutton.addEventListener("click", nextPage);

    
    const deletebuttonContainer = document.getElementById("deletebuttonContainer");
    const deletebutton=document.createElement("button");
    deletebutton.textContent='Delete';
    deletebuttonContainer.appendChild(deletebutton);
    deletebutton.addEventListener("click", deletePokemon);


    const editbuttonContainer = document.getElementById("editbuttonContainer");
    const editbutton=document.createElement("button");
    editbutton.textContent='Edit';
    editbuttonContainer.appendChild(editbutton);
    editbutton.addEventListener("click", editPokemon);


    const savebuttonContainer = document.getElementById("savebuttonContainer");
    const savebutton=document.createElement("button");
    savebutton.textContent='Save';
    savebuttonContainer.appendChild(savebutton);
    savebutton.addEventListener("click", savePokemon);


    const saveallbuttonContainer = document.getElementById("saveallbuttonContainer");
    const saveallbutton=document.createElement("button");
    saveallbutton.textContent='Save all';
    saveallbuttonContainer.appendChild(saveallbutton);
    saveallbutton.addEventListener("click", saveAllPokemon);
    



    const insertbuttonContainer = document.getElementById("insertbuttonContainer");
    const insertbutton=document.createElement("button");
    insertbutton.textContent='Insert';
    insertbuttonContainer.appendChild(insertbutton);
    insertbuttonContainer.addEventListener("click", insertPokemon);
    
    showfirstpokemon();
    
    const firstbuttonContainer=document.getElementById('firstpokemonbuttonContainer');
    const firstbutton=document.createElement("button");
    firstbutton.textContent='First Pokemon';
    firstbuttonContainer.appendChild(firstbutton);
    firstbuttonContainer.addEventListener('click',showfirstpokemon)

    const lastbuttonContainer=document.getElementById('lastpokemonbuttonContainer');
    const lastbutton=document.createElement("button");
    lastbutton.textContent='Last Pokemon';
    lastbuttonContainer.appendChild(lastbutton);
    lastbuttonContainer.addEventListener('click',showlastpokemon);


const sortButtonContainer = document.getElementById("sortButtonContainer");
const sortButton = document.createElement("button");
sortButton.textContent = "Sort by name";
sortButtonContainer.appendChild(sortButton);
sortButton.addEventListener("click", sortPokemonbyname);

const sortIndexButtonContainer = document.getElementById("sortpokedexButtonContainer");
const sortIndexButton = document.createElement("button");
sortIndexButton.textContent = "Sort by Pokedex #";
sortIndexButtonContainer.appendChild(sortIndexButton);
sortIndexButton.addEventListener("click", sortPokemonBydexNumber);
}



function showfirstpokemon()
{
   index=0;
   updateimage();
}
function showlastpokemon()
{
  index=pokemonInfo.length-1;
  updateimage();
  
}

function prevPage() {
  
  if (index < 0)
   {
    index++;

  }
  else
  {
    index--;
    updateimage();
  }

}

function nextPage() 
{
  
  if (index < pokemonInfo.length - 1) 
  {
    index++;
    updateimage();
    
  } 
  else {
    alert('Already at the last Pokemon.');
     }

}
function deletePokemon()
{
  if(index==0)
  {
    alert("can't remove the beginning index");
  }
  else
  {
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'deletePokemon.php', true);
    
    
 
    
    

    //xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    //let dexIdentification=JSON.stringify(pokemonInfo[index].Pokedex_Number);
    //alert(dexIdentification);
    //xhr.send(dexIdentification);
    xhr.send(JSON.stringify({ Pokedex_Number: pokemonInfo[index].Pokedex_Number }));

    pokemonInfo.splice(index,1);
    index=0;
    updateimage();
  }


  


}


function updateimage() {
  var pokemonImage = pokemonInfo[index].img;

  // Create an img element
  var imgElement = document.createElement('img');
  imgElement.src = pokemonImage;

  // Append the img element to the 'jsonInfo' div
  var jsonInfoDiv = document.getElementById('jsonInfo');
  jsonInfoDiv.innerHTML = ''; // Clear the existing content
  jsonInfoDiv.appendChild(imgElement);
  updateInfo();
}

function updateInfo()
{
  var pokedexNum=document.getElementById('PokemonNum')
pokedexNum.value=pokemonInfo[index].Pokedex_Number;

  
  var pokemonEvolution=document.getElementById('Evolution');
  pokemonEvolution.value=pokemonInfo[index].evolution;

  var pokemonElement=document.getElementById('Element');
  pokemonElement.value=pokemonInfo[index].element;

  var pokemonisLegendary=document.getElementById('Legendary');
  pokemonisLegendary.value=pokemonInfo[index].legendary;

  var pokemonNames=document.getElementById('Names');
  pokemonNames.value=pokemonInfo[index].name;


 document.getElementById("indexInfo").innerHTML="Pokemon Item Index"+"["+index+"]";
 document.getElementById("sizeofCollection").innerHTML="Items in the collection = "+pokemonInfo.length;
}

function savePokemon()
{
  pokemonInfo[index].Pokedex_Number = document.getElementById('PokemonNum').value;
  pokemonInfo[index].evolution = document.getElementById('Evolution').value;
  pokemonInfo[index].element = document.getElementById('Element').value;
  pokemonInfo[index].legendary = document.getElementById('Legendary').value;
  pokemonInfo[index].name = document.getElementById('Names').value;

  saveState=true;

}

function insertPokemon()
{


  if(saveState==true)
  {
  var jsonStr=JSON.stringify(pokemonInfo)
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'pokemonInsert.php', true);
  xhr.send(jsonStr);
  saveState=false;
  }
  else{
    pokemonInfo.length+=1;
    index=pokemonInfo.length-1;
  
  
  
  
    pokemonInfo[index]={Pokedex_Number:'',evolution:'',element:'',name:'',legendary:''};
    showlastpokemon();
  }

 

  /*
  var jsonStr=JSON.stringify(pokemonInfo)
  //ajaxRequest("insertPokemon.php",index);
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'Pokemoninsert.php', true);
  xhr.send(jsonStr);
  */
}

function editPokemon()
{
  var textboxes = document.querySelectorAll('input[type="text"]');
  
  // Toggle the readonly property of each text box
  textboxes.forEach(function (textbox) {
    textbox.readOnly = !textbox.readOnly;
  });
  

}
//this does not work the way it is suppose to
function saveAllPokemon()
{
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4) {
      if (xhr.status == 200) {
        // Handle the success response from the server, if needed.
        alert('Data saved successfully');
      } else {
        // Handle the error response from the server, if needed.
        alert('Error saving data');
      }
    }
  };

  xhr.open('POST', 'saveAllPokemon.php', true);
  //xhr.setRequestHeader('Content-Type', 'application/json;charset=UTF-8');

var jsonstr=JSON.stringify(pokemonInfo);
xhr.send(jsonstr);
  //alert(JSON.stringify(pokemonInfo));


  //xhr.send(JSON.stringify({ action: 'saveAll', data: pokemonInfo }));
}

function sortPokemonbyname() {
  var xhr = new XMLHttpRequest();

  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      // Parse the JSON response
      var sortedData = JSON.parse(xhr.responseText);

      // Update the pokemonInfo array with the sorted data
      pokemonInfo = sortedData;

      // After sorting, you may want to update the displayed information
      index = 0; // Reset the index to the first Pokemon
      updateimage();
    }
  };

  xhr.open('GET', 'sortPokemon.php', true);
  xhr.send();
}




function sortPokemonBydexNumber() {
  pokemonInfo.sort((a, b) => a.Pokedex_Number - b.Pokedex_Number);

  // After sorting, you may want to update the displayed information
  index = 0; // Reset the index to the first Pokemon
  updateimage();
}
