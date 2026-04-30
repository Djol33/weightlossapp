<?php

namespace View;

class ViewEditRecipie extends View
{
    private $data;



    public function __construct($dataRecepie)
    {
        $this->data=$dataRecepie;


    }
    public function Show()
    {


        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izmeni - '.$this->data[0]["name"].'</title>
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

 </head>
<body><div id="editrec">
  ';



        $html.=' <form id="recipe-form" method="POST" action="updategeneraldatarecepie" enctype="multipart/form-data">
    <div class="form-group">
    <h1>Osnovni Podaci</h1>
      <label for="recipe-name">Naziv recepta:</label>
      <input type="text" id="recipe-name" name="title" required value="'.$this->data[0]["name"].'">
            <label for="recipe-description">Opis:</label>
      <textarea id="recipe-description" name="description" required>'.$this->data[0]["description"].'</textarea>
      <input type="hidden" name="id_recept" value="'.$this->data[0]["id_recept"].'"/>
            <input type="submit" value="Potvrdi">
    </div>
</form>
    <div class="form-group" id="ingredients-container">
      <h1>Namirnice i količina</h1><table>
      
    <tbody>
    ';
        foreach($this->data as $row){
            $html.='
      <tr>
 
      <td>'.$row["naziv"].'</td>
      <td>'.$row["grami"].'</td>
 
 <td>
        <form class="delete" action="deleteIngredient" method="POST">
               <input type="hidden" name="id_recept" value="'.$this->data[0]["id_recept"].'"/>
              <input type="hidden" name="ingredient" value="'.$this->data[0]["rnid"].'"/>
              <input type="submit" value="Obriši"/>
</form></td>
</tr>
        


';
        }
        $html.='       </table> 
    </div>     <datalist id="listahrane">

        </datalist>';
        $html.="<form id='addIngred' action = 'addingred' method='POST'>
<h1>Dodaj Namirnicu</h1>
            <input type='text' list='listahrane' name='naziv' id ='naziv' placeholder='Namirnica'/>
            <input type='number' name='gram' id ='grami' placeholder='Količina (u gramima)'/>
              <input type='hidden' name='id_recept' value='".$this->data[0]["id_recept"]."'/>
            <input type='submit' value='Dodaj'/>
            </form>
";


        $html.='



    <div id="controlSlikaSub">
    <form id="slika" enctype="multipart/form-data" method="POST" action="updateRecipieImage">
         <input type="file" name="banner" id="banner"/>
      <label for="banner" id="submitSlika">Dodaj Novu Sliku</label>
    <input type="hidden"  name="id_recept"  value="'.$this->data[0]["id_recept"].'"/>
    <input type="submit" value="Zamenite Sliku"/>
    
    
</form>
    <script>
        document.getElementById("banner").addEventListener("change", function() {
            document.getElementById("slika").submit();
        });
    </script>
';

        if($this->data[0]['image']){
            $html.='
     <form id="slikaDel" enctype="multipart/form-data" method="POST" action="updateRecipieImage"> 
    <input type="hidden" name="id_recept" value =   "'.$this->data[0]["id_recept"].'"/>
    <input type="submit" value="Obrišite Sliku"/>
</form>
 
    </div>


  ';
        }



        $html.=' <script src="View\public\js\header.js" type="application/javascript"></script>';
        $html.=' <script src="View\public\js\recepthrana.js" type="application/javascript"></script><script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>';

        $html.=" </div></div></body></html>";
        return $html;
    }


}