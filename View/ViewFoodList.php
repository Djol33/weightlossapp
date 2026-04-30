<?php

namespace View;

class ViewFoodList extends View
{
    private $foodList;

    public function __construct($foodList)
    {
        $this->foodList = $foodList;

    }
    public function Show()
    {

        $html='<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Namirnica</title>
        <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
 
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

</head>
<body><div id="listaNamirnica">
<form action="DeleteFood" method="POST">
<table> <tbody>';
        $html.="<thead><tr><th>check</th><th>Naziv</th><th>Proteini</th><th>Ugljeni hidrati</th><th>Masti</th> </tr></thead>";
        foreach($this->foodList as $row){

            $html.="<tr><td><input type='checkbox' name='id[]' value='".$row["id"]."'></td><td>".$row["naziv"]."</td><td>".$row["protein"]."</td><td>".$row["carbs"]."</td><td>".$row["fats"]."</td> </tr>";
        }
        $html.="</tbody></table><input type='submit' value='Obriši Odabrane Namirnice'/></form>";

        $html.='
<h1>Dodaj Namirnicu</h1>
        <form id="dodajNamirnicu" action="DodajNamirnicu" method="post">
    <div>
        <label for="naziv">Naziv</label>
        <input type="text" id="naziv" name="naziv" placeholder="Unesite naziv" required>
    </div>
    <div>
        <label for="proteini">Proteini (g)</label>
        <input type="number" id="proteini" name="proteini" placeholder="Unesite količinu proteina" required>
    </div>
    <div>
        <label for="ugljeni_hidrati">Ugljeni hidrati (g)</label>
        <input type="number" id="ugljeni_hidrati" name="ugljeni_hidrati" placeholder="Unesite količinu ugljenih hidrata" required>
    </div>
    <div>
        <label for="masti">Masti (g)</label>
        <input type="number" id="masti" name="masti" placeholder="Unesite količinu masti" required>
    </div>
    <input type="submit"value="Dodaj"/>
</form>';

        $html.=' <script src="View\public\js\header.js" type="application/javascript"></script><script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>';

        $html.="</div></body></html>";
        return $html;


    }
}