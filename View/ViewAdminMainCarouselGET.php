<?php

namespace View;

class ViewAdminMainCarouselGET extends View
{
    private $activeCarousel;

    public function __construct($activeCarousel)
    {
        $this->activeCarousel = $activeCarousel;

    }
    public function Show()
    {
        $html='<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carousel</title>
        <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>

 <script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

</head>
<body><div id="carousel">

';
        if(count($this->activeCarousel)){
            $html.="<table style='border 1px solid black;'><thead><tr><th>id</th><th>slika</th><th>putanja</th><th>Obriši</th></tr></thead>
    <tbody>
";
            foreach($this->activeCarousel as $row){
                $html.="<tr><td>".$row["id"]."</td><td><img src='".$row["image_loc"]."'/></td><td>".$row["href"]."</td>";
                $html.="<td><form id='admin_carousel' action='admin_carousel' method='POST'>
                    <input type='hidden' value='".$row["id"]."' name='id'/>
                    <input type='submit' value='Obriši'/></form></td>
";
            }
            $html.="</tbody></table>";

        }

        $html.='<form id="addCarousel" enctype="multipart/form-data" action="AdminMainCarousel" method ="POST">
<h1>Dodaj Novu Sliku</h1>
        <input type="text" name="href" id="href" placeholder="link">
        <input type="file" name="slika" id="slika"/>
        <label for="slika">Dodaj Sliku</label>
            <input type="submit" value="Dodaj Carousel"/>

';
        $html.='<script src="View/public/js/header.js" type="application/javascript"></script>';
        $html.="</div></body></html>";

        return $html;
    }

}