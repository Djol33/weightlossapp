<?php

namespace View;

class ViewDietData extends View
{
    private $data;
    private $diet_info;
    public function __construct($data, $diet_info){
        $this->data = $data;
        $this->diet_info = $diet_info;
    }

    public function Show()
    {/*
        echo "<pre>";
        var_dump($this->data);
        echo "</pre>"*/
;
        $html='<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dnevni unos kalorija</title>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

    <script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
</head>
<body><div id="dietwrapper">
    <h1 id="title">'.$this->data["general_data"]["title"].'</h1>

';
        $html.="<div id='description'>";
        $array_description = explode("\n", $this->data["general_data"]["description"]);
        foreach ($array_description as $row){
            $html.= "<p>".$row."</p>";
        }
        $html.="</div>";


        $html.="<h1>".$this->data["general_data"]["title"]." -  Prednosti </h1>";
        $html.="<ul>";


        foreach($this->data["pro"] as $row){
            $form="";
            if($_SESSION["rolename"]==2){
                $form = "<form action='obrisidijetapolje' method='POST'>
            <input type='hidden' value = '".$this->data["general_data"]["id"]."' name='diet_id'/>
                        <input type='hidden' value = '".$row["id"]."' name='field_id'/>
                                    <input type='hidden' value ='pros' name='type'/>
                                    
            <input type='submit' value='Obriši'/>
            </form>
";

            }

            $html.="<li>".$row["text"]." ".$form."</li>";

        }
        $html.="</ul>";

        $html.="<h1>".$this->data["general_data"]["title"]." -  Mane </h1>";
        $html.="<ul>";

        foreach($this->data["cons"] as $row){
            $form="";
            if($_SESSION["rolename"]==2){
                $form = "<form action='obrisidijetapolje' method='POST'>
            <input type='hidden' value = '".$this->data["general_data"]["id"]."' name='diet_id'/>
                        <input type='hidden' value = '".$row["id"]."' name='field_id'/>
                                    <input type='hidden' value ='cons' name='type'/>
                                    
            <input type='submit' value='Obriši'/>
            </form>

";

            }
            $html.="<li>".$row["text"]." ".$form."</li>";
        }
        $html.="</ul>";

        $html.="<h1>".$this->data["general_data"]["title"]." -  Saveti </h1>";
        $html.="<ul>";

        foreach($this->data["advice"] as $row){
            $form="";
            if($_SESSION["rolename"]==2){
                $form = "<form action='obrisidijetapolje' method='POST'>
            <input type='hidden' value = '".$this->data["general_data"]["id"]."' name='diet_id'/>
                        <input type='hidden' value = '".$row["id"]."' name='field_id'/>
                                    <input type='hidden' value = 'advice' name='type'/>
                                    
            <input type='submit' value='Obriši'/>
                        </form>

";

            }
            $html.="<li>".$row["text"]." ".$form."</li>";
        }
        $html.="</ul>";
        if(!$this->diet_info){
            $html.="<form id='zapocni_dijetu' method='POST' action='zapocni_dijetu'>
            <input type='hidden' name='id_dijeta' value = '".$this->data["general_data"]["id"]."'/>
            <input type='submit' value ='ZAPOČNI DIJETU'/>
            </form>
";
        }
        else{
            $html.="<form id='obustavi_dijetu' method='POST' action='obustavi_dijetu'>

            <input type='submit' value ='ZAVRŠI DIJETU'/>
            </form>
";

            if($_SESSION["rolename"]==2){
                $html.="<h2 style='margin-bottom:15px'>Dodaj Polje</h2>";
                $html.="<form id='dodajpolje' action='addFieldDiet' method='POST'>";

                $html.="            <input type='hidden' name='id_dijeta' value = '".$this->data["general_data"]["id"]."'/>";
                $html.="<select name='type'><option value='pros'>Prednost</option><option value='cons'>Mane</option><option value='advice'>Savet</option></select>";
                $html.="<input type='text' name='text' placeholder='text'/><input type='submit' value='potvrdi'/></form>";
                $html.="<a href='editujDijetu?id=".$this->data["general_data"]["id"]."'>Edituj Osnove Podatke</a>";
            }

        }
$html.=' <script src="View\public\js\header.js" type="application/javascript"></script>';

        $html.="</div></body></html>";



    return $html;

    }
}