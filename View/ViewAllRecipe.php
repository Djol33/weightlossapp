<?php

namespace View;

class ViewAllRecipe extends View
{

    public function __construct()
    {

    }
    public function Show()
    {

        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
 <script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <title>Svi Recepti</title>
</head>
<body><div id="svi_recepti"><h1 style="margin:10px auto;text-align: center">Svi Recepti</h1><div id="filter">
<input type="text" name="search" id="search" placeholder="Pretraga po nazivu"/>

<select id="order_by">
<option value="1">Noviji</option>
<option value="2">Stariji</option>
<option value="3">A-Z</option>
<option value="4">Z-A</option>
</select>

</div><div id="recepti"></div></div>';
        $html.=' <script src="View\public\js\receptiget.js" type="application/javascript"></script>';
        $html.=' <script src="View\public\js\header.js" type="application/javascript"></script><script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>';


$html.="</body></html>";
return $html;





    }
}