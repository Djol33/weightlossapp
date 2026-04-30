<?php

namespace View;

class ViewHome extends View
{
    private $carousel;
    private $lastRecipe;
    public function __construct($carousel,$lastRecipe)
    {
        $this->carousel=$carousel;
        $this->lastRecipe=$lastRecipe;
        
    }
    public function Show()
    {
        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
            <script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

    <title>Početna</title>
</head>
<body>';

        if(count($this->carousel)){
            $html.='
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    ';

        foreach($this->carousel as $slika){
            $html.='<div class="carousel-item active">
    <a href ="'.$slika["href"].'">
      <img src="'.$slika["image_loc"].'" class="d-block w-100" alt="'.$slika["alt"].'">
    </a></div>';
        }

            $html.='

  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

 
        ';
        }


    //o nama
/*
        $html.="<div id='onama'>


<div id='onamatekst'>
<h2>Do Leta Starleta</h2>
<p>Uz nas prati kalorije, smršaj i jedi kao da nisi na dijeti </p>
</div>
<img src='View/public/images/index/onama.png' alt='o_nama_slika'/>


</div>";*/
        if($this->lastRecipe){
            $html.="<div id='pocetnarecept'>";
              $html.="<h1>Novi Recepti</h1>";
            $html.="<div id='recepti_home'>";


            foreach($this->lastRecipe as $recept){
                extract($recept);
                $html.="<div class='card_recept'> <div class='recept_image' style='background-image:url($image)'></div>  <a href='recept?id=$id'><h2>$name</h2></a></div>";

            }



            $html.="</div></div>";
        }




        $html.='  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="View\public\js\header.js" type="application/javascript"></script></body></html>';
    return $html;

    }

}