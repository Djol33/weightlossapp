<?php

namespace View;

class ViewEditDiet extends View
{
    private $data;

    public function __construct($data)
    {
        $this->data=$data;

    }
    public function Show()
    {
        $html='<!DOCTYPE html>
<html lang="en">
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
    <meta charset="UTF-8"/>
 <script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
    
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

 
    <title>Izmeni Dijetu</title>
</head>
<body>
<div id="dietcreate">


    <form id="editDiet" action="editDiet" method="POST">
        <label for="title">Naslov</label>
        <input type="text" id="title" name="title" maxlength="50" value="'.$this->data["title"].'" required>
    <input type="hidden" id="id" name="id" value="'.$this->data["id"].'" >
        <label for="protein">Proteini (u %)</label>
        <input type="number" id="protein" name="protein" value="'.$this->data["protein"].'"  required>
    
        <label for="fat">Masti (u %)</label>
        <input type="number" id="fat" name="fat" value="'.$this->data["fat"].'"  required>
    
        <label for="carb">Ugljeni hidrati (u %)</label>
        <input type="number" id="carb" name="carb" value="'.$this->data["carb"].'"  required>
    
        <label for="description">Opis</label>
        <textarea id="description" name="description"   rows="4" required>'.$this->data["description"].'</textarea>
    
        <input type="submit" value="Potvrdi Izmene"/>
    </form>
</div>

    <form id="deleteDiet" action="obrisidijetu" method="post">
        <input type="hidden" id="id" name="id" value="'.$this->data["id"].'" />
            <input type="submit" value="Obriši Dijetu"/>
</form>

<script src="View/public/js/header.js" type="application/javascript"></script>
</body>
</html>';

    return $html;
    }
}