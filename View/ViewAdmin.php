<?php

namespace View;

class ViewAdmin extends View
{
    private $data;
    private $logs;
    public function __construct($data,$logs)
    {
        $this->data = $data;
        $this->logs=$logs;

    }
    public function Show()
    {
        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/> 
<script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

</head>
<body><div id="admin">';
        $html.="<nav id='adminheader'><ul>
<li>
<a href='admin_carousel'>Carousel</a>
</li>
<li><a href='addDiet'>Dodaj Novu Dijetu</a></li>
<li><a href='adminheader'>Header</a></li>

<li><a href='AdminAddUsers'>Dodaj Korisnika</a></li>
<li><a href='AdminGetActiveUsers'>Obriši Korisnika</a></li>
<li><a href='AdminDietList'>Lista Dijeta</a></li>
<li><a href='ShowFoodList'>Lista Namirnica</a></li>

</ul>
</nav>
".$this->data.
 "
<p>Ukupno ulogovano: 
"
    .  $this->logs . "</p>

<script src='View\public\js\header.js' type='application/javascript'></script>
</div></body></html>
";




        return $html;
    }
}