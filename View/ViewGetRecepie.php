<?php

namespace View;

class ViewGetRecepie extends View
{
    private $data;

    public function __construct($data)
    {
        $this->data=$data;

    }
    public function Show()
    {

        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>'.$this->data[0]["name"].'</title>
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
            <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>               <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

</head>
<body>
    <div id="recept">';
    for($i = 0; $i <count($this->data);$i++){
        if($i == 0){
            $html.="<style>
.slika{
    background-image: url( ".$this->data[0]["image"].");
    background-size: cover;
    background-repeat: no-repeat;;
    width:100%;
    height:400px;
}

</style>";

                $html.="<div class='slika'></div>";

            $html.="<h1 id='naziv_recepta'>".$this->data[$i]["name"]."</h1>";
            $html.="<p id='datum'>Postavljeno: ".date('d/m/Y',  strtotime(($this->data[$i]["created_at"])))."</p>";
            $html.="<h2>Sastojci</h2>";

            $html.="<ul>";

        }
        $html.="<li>".$this->data[$i]["naziv"]." (".$this->data[$i]["grami"]." grama)</li>";

        if($i == count($this->data)-1) {

        $html.="</ul><h2>Priprema</h2>";
        $html.="<div id='opis'>".$this->data[0]["description"]."</div>";
        }


    }
    if(isset($_SESSION["id"]) &&( $this->data[0]["id_user"] == $_SESSION["id"] || $_SESSION["rolename"]==2)){
        $html.="<a href=edit_recipie?id=".$this->data[0]["rec_id"].">Izmeni</a>";
        $html.="
        <form id='delrec' method='POST' action ='delrec'>
        
        <input type='hidden' name='id_recept' value='".$this->data[0]["rec_id"]."'/>
        <input type='submit' value='Obriši'/>
        </form>
        ";
    }



    $html.=' <script src="View\public\js\header.js" type="application/javascript"></script><script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>';
    $html.="</div></body></html>";
    return $html;
    }

}