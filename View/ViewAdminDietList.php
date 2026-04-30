<?php

namespace View;

class ViewAdminDietList extends View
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista dijeta</title>
        <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
<script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

</head>
<body><div id="admindietlist">';

        $html.='<table><thead><tr><th>id</th><th>Link</th></tr></thead><tbody>';
        foreach($this->data as $row){
            $html.="<tr><td>".$row["id"]."</td><td><a href='dijeta_podaci?id=".$row["id"]."'>".$row["title"]."</a></td></tr>";
        }

        $html.="</table>";
        $html.=' <script src="View\public\js\header.js" type="application/javascript"></script>';
        $html.="</div></body></html>";
        return $html;
    }

}