<?php

namespace View;

class ViewDailyCaloriesIntake extends View
{
    private $data;
    private $tdee;

    public function __construct($data, $tdee)
    {
        $this->data=$data;

        $this->tdee=$tdee;
    }
    public function Show()
    {
        $html='<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body{
            min-height:100vh;
            display:flex;
            flex-direction: column;

            justify-content: space-between;

        }
    </style>
    <meta charset="UTF-8">
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dnevni unos kalorija</title>
        <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
<script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
        <script src="View/public/js/graph.js" type="application/javascript"></script>
</head>
<body><div id="dailycaloriewrap">
    <h1>Dnevni Unos Kalorija</h1>

';
        if(count($this->data)){
$html.='    <table><thead>    <tr>
        <th>red. br.</th>
        <th>Naziv</th>
        <th>Gramaža</th>
        <th>Kcal</th>
        <th>Obriši</th>
    </tr></thead><tbody>';
            $total = 0;
            $i =0;
            foreach($this->data as $row){
                extract($row);
                $calcKcal = (($protein*$weight)/100)*4 + (($carbs*$weight)/100)*4 +(($fats*$weight)/100)*9;
                $i++;
                $html.= "<tr><td>$i</td><td>$naziv</td><td>$weight</td><td>$calcKcal</td>"."<td><form action='deleteMeal' method='POST'>
    <input type='hidden' name='id' value='".$row["id"]."'/>
    <input type='submit' value='Potvrdi'/></td>
</form>"."</tr>";
                $total +=$calcKcal;
            }
            $html.="</tbody></table>";
            $html.="<h2>Ukupno unetih kalorija za danas: $total kcal</h2>";
            if($this->tdee- $total >= 0 ){
                $html.="<h2>Dozvoljeno za unos za danas: ".$this->tdee- $total." kcal</h2>";
            }else{
                $html.="<h2>Unos je prekoračen za: ". abs( $this->tdee- $total)."kcal</h2>";
            }

            $html.="<a id='link' href='unos_obroka'>Unesite Obroke</a>";
            $html.="<h2>Skala Makronutrijenata</h2>";
            $html.="<div id='chart'></div>";
            $html.= "</div></body></html>";
        }else{
            $html.="<p>Nema Unetih obroka za danas</p>";

        }
        $html.=' <script src="View\public\js\header.js" type="application/javascript"></script>';



    return $html;

    }
}